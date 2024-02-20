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
use App\Modules\SalesFlow\Cart\Services\CartBuilder\Exceptions\CartBuilderExceptions;
use App\Modules\SalesFlow\Cart\Services\CouponApplier\CouponApplier;
use App\Modules\SalesFlow\Cart\Services\CouponApplier\CouponApplierException;
use App\Modules\SalesFlow\Utilities\RequestUserAgent;
use App\Modules\Shop\Entities\Product;
use Illuminate\Support\Facades\Gate;

class CartBuilder
{
    public function __construct(
        private readonly CartData $cartData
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
        $cart = $this->getCart();
        $cartItem = $this->getCartItem($cart);
        event(new AddedItemToCart($cart, $cartItem, $user));
        $this->storeAdditive($cartItem->id);
        $this->applyCouponIfExists($cart, $user);

        return new CartBuilderResponse($cart, $cartItem);
    }

    private function getCart(): Cart
    {
        $cart = $this->findCart();
        if (null !== $cart) {
            return $cart;
        }
        $cart = $this->storeCart();
        event(new CartCreated($cart, $this->cartData->getUser()));

        return $cart;
    }

    private function findCart(): ?Cart
    {
        return Cart::query()
            ->where('user_id', '=', $this->cartData->getUser()->id)
            ->whereIn('status', [CartStatus::DRAFT, CartStatus::PENDING])
            ->first();
    }

    private function storeCart(): Cart
    {
        $cart = new Cart;
        $cart->user_id = $this->cartData->getUser()->id;
        $cart->ip = $this->cartData->getUserIp();
        $cart->status = CartStatus::DRAFT;
        $cart->source_device = RequestUserAgent::isMobile() ? CartSourceDevice::APP : CartSourceDevice::WEB;
        $cart->save();

        return $cart;
    }

    private function getCartItem(Cart $cart): CartItem
    {
        $item = $this->findCartItem($cart);
        if (null !== $item) {
            return $item;
        }

        return $this->storeCartItem($cart);
    }

    private function findCartItem(Cart $cart): ?CartItem
    {
        $entity = $this->cartData->getEntity();
        $variant = $this->cartData->getVariant();

        return CartItem::query()
            ->where('cart_id', '=', $cart->id)
            ->where('entity_type', '=', $entity->getMorphClass())
            ->where('entity_id', '=', $entity->getKey())
            ->when(
                null !== $variant,
                fn ($query) => $query
                    ->where('variant_type', '=', $variant->getMorphClass())
                    ->where('variant_id', '=', $variant->getKey())
            )
            ->first();
    }

    private function storeCartItem(Cart $cart): CartItem
    {
        $entity = $this->cartData->getEntity();
        $variant = $this->cartData->getVariant();

        $item = new CartItem;
        $item->cart_id = $cart->id;
        if ($entity instanceof Product && null !== $variant) {
            $item->variant_type = $variant->getMorphClass();
            $item->variant_id = $variant->getKey();
            $price = $variant->price_percent ?? $variant->getAttribute('price');
        } else {
            $price = $entity->getAttribute('price') ?? $entity->payload['price'];
        }
        $item->entity_type = $entity->getMorphClass();
        $item->entity_id = $entity->getKey();
        $item->price = $price;
        $item->final_price = $item->calculateFinalPrice();
        $item->quantity = $this->cartData->getQuantity();
        $item->save();

        return $item;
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
