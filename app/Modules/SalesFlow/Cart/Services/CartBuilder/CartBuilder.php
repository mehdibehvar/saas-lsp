<?php

namespace App\Modules\SalesFlow\Cart\Services\CartBuilder;

use App\Core\User\Entities\User;
use App\Modules\SalesFlow\Cart\Entities\Additive;
use App\Modules\SalesFlow\Cart\Entities\Cart;
use App\Modules\SalesFlow\Cart\Entities\CartItem;
use App\Modules\SalesFlow\Cart\Enums\CartSourceDevice;
use App\Modules\SalesFlow\Cart\Enums\CartStatus;
use App\Modules\SalesFlow\Cart\Events\AddedItemToCart;
use App\Modules\SalesFlow\Cart\Events\CartCreated;
use App\Modules\SalesFlow\Cart\Repositories\CartItemRepository;
use App\Modules\SalesFlow\Cart\Repositories\CartRepository;
use App\Modules\SalesFlow\Cart\Services\CartBuilder\Exceptions\CartBuilderExceptions;
use App\Modules\SalesFlow\Cart\Services\CouponApplier\CouponApplier;
use App\Modules\SalesFlow\Cart\Services\CouponApplier\CouponApplierException;
use App\Modules\SalesFlow\Cart\Utilities\CartItemPriceUtility;
use App\Modules\SalesFlow\Utilities\RequestUserAgent;
use App\Modules\Shop\Entities\Product;
use Illuminate\Support\Facades\Gate;

class CartBuilder
{
    public function __construct(
        private readonly CartData $cartData,
        private readonly CartRepository $cartRepository,
        private readonly CartItemRepository $cartItemRepository,
    ) {
    }

    /**
     * @throws CartBuilderExceptions
     * @throws CouponApplierException
     */
    public function build(): CartBuilderResponse
    {
        $response = Gate::inspect('add', [Cart::class, $this->cartData->getEntity()]);
        if ($response->denied()) {
            throw CartBuilderExceptions::policyException($response->message());
        }

        $user = $this->cartData->getUser();
        $cart = $this->findOrCreateCart();
        $cartItem = $this->findOrCreateCartItem($cart);
        event(new AddedItemToCart($cart, $cartItem, $user));
        $this->storeAdditive($cartItem->id);
        $this->applyCouponIfExists($cart, $user);

        return new CartBuilderResponse($cart, $cartItem);
    }

    private function findOrCreateCart(): Cart
    {
        $cart = $this->findCart();
        if (null !== $cart) {
            return $cart;
        }
        $cart = $this->createCart();
        event(new CartCreated($cart, $this->cartData->getUser()));

        return $cart;
    }

    private function findCart(): ?Cart
    {
        return $this->cartRepository
            ->where('user_id', $this->cartData->getUser()->id)
            ->whereIn('status', [CartStatus::DRAFT, CartStatus::PENDING])
            ->first();
    }

    private function createCart(): Cart
    {
        return $this->cartRepository
            ->create([
                'user_id' => $this->cartData->getUser()->id,
                'ip' => $this->cartData->getUserIp(),
                'status' => CartStatus::DRAFT,
                'source_device' => RequestUserAgent::isMobile() ? CartSourceDevice::APP : CartSourceDevice::WEB,
            ]);
    }

    private function findOrCreateCartItem(Cart $cart): CartItem
    {
        $item = $this->findCartItem($cart);
        if (null !== $item) {
            return $item;
        }

        return $this->createCartItem($cart);
    }

    private function findCartItem(Cart $cart): ?CartItem
    {
        $entity = $this->cartData->getEntity();
        $variant = $this->cartData->getVariant();

        $query = $this->cartItemRepository
            ->where('cart_id', $cart->id)
            ->where('entity_type', $entity->getMorphClass())
            ->where('entity_id', $entity->getKey());

        if (null !== $variant) {
            $query->where('variant_type', '=', $variant->getMorphClass())
                ->where('variant_id', '=', $variant->getKey());
        }

        return $query->first();
    }

    private function createCartItem(Cart $cart): CartItem
    {
        $entity = $this->cartData->getEntity();
        $variant = $this->cartData->getVariant();

        if ($entity instanceof Product && null !== $variant) {
            $variantType = $variant->getMorphClass();
            $variantId = $variant->getKey();
            $price = $variant->price_percent ?? $variant->getAttribute('price');
        } else {
            $price = $entity->getAttribute('price') ?? $entity->payload['price'];
        }

        return $this->cartItemRepository
            ->create([
                'cart_id' => $cart->id,
                'entity_type' => $entity->getMorphClass(),
                'entity_id' => $entity->getKey(),
                'price' => $price,
                'final_price' => CartItemPriceUtility::calculateFinalPrice($price, $cart),
                'quantity' => $this->cartData->getQuantity(),
                'variant_type' => $variantType ?? null,
                'variant_id' => $variantId ?? null,
            ]);
    }

    private function storeAdditive(int $cartItemId): void
    {
        $additiveData = $this->cartData->getAdditive();
        if (empty($additiveData)) {
            return;
        }

        Additive::query()->updateOrCreate([
            'cart_item_id' => $cartItemId,
        ], [
            'data' => $additiveData,
        ]);
    }

    /**
     * @throws CouponApplierException
     */
    private function applyCouponIfExists(Cart $cart, User $user): void
    {
        $couponLabel = $this->cartData->getCouponLabel();
        if (null === $couponLabel) {
            return;
        }

        (new CouponApplier($cart, $couponLabel, $user))->apply();
    }
}
