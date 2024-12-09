<?php

declare(strict_types = 1);

/*
 * This file is part of the LSP API and Panels projects
 *
 * Copyright (c) >= 2023 LSP
 *
 * file that was distributed with this source code.
 *
 * Feel free to edit as you please, and have fun.
 * Please follow OOP, SOLID and linux philosophy in development and becarefull about anti-patterns
 *
 * @CTO Mehrdad Dadkhah <dadkhah.ir@gmail.com>
 */

namespace App\Modules\SalesFlow\Cart\Services\CartBuilder;

use App\Core\General\Services\ResponseFactory\AccessResponse;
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
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Gate;
use Prettus\Validator\Exceptions\ValidatorException;

class CartBuilder
{
    public function __construct(
        private readonly CartData $cartData,
        private readonly CartRepository $cartRepository,
        private readonly CartItemRepository $cartItemRepository,
    ) {
    }

    /**
     * @throws CouponApplierException
     * @throws CartBuilderExceptions
     * @throws ValidatorException
     */
    public function build(): CartBuilderResponse
    {
        $user     = $this->cartData->getUser();
        $cart     = $this->findOrCreateCart();
        $cartItem = $this->findOrCreateCartItem($cart);
        event(new AddedItemToCart($cart, $cartItem, $user));
        $this->storeAdditive($cartItem->id);
        $this->applyCouponIfExists($cart, $user);

        return new CartBuilderResponse($cart, $cartItem);
    }

    /**
     * @throws CartBuilderExceptions|\Prettus\Validator\Exceptions\ValidatorException
     */
    private function findOrCreateCart(): Cart
    {
        $cart = $this->findCart();
        if (null !== $cart) {
            if (!$this->cartData->isHidden()) {
                return $cart;
            }
            $this->cartRepository->update(['status' => CartStatus::CANCELED], $cart->id);
        }

        $response = $this->applyCartPolicy();
        if ($response->denied()) {
            throw CartBuilderExceptions::policyException($response->message());
        }
        $cart = $this->createCart();
        event(new CartCreated($cart, $this->cartData->getUser()));

        return $cart;
    }

    private function findCart(): ?Cart
    {
        return $this->cartRepository
            ->where('user_id', $this->cartData->getUser()->id)
            ->where('hidden', $this->cartData->isHidden())
            ->whereIn('status', [CartStatus::DRAFT, CartStatus::PENDING])
            ->first()
        ;
    }

    private function createCart(): Cart
    {
        return $this->cartRepository
            ->create([
                'user_id'       => $this->cartData->getUser()->id,
                'ip'            => $this->cartData->getUserIp(),
                'status'        => CartStatus::DRAFT,
                'hidden'        => $this->cartData->isHidden(),
                'source_device' => RequestUserAgent::isMobile() ? CartSourceDevice::APP : CartSourceDevice::WEB,
            ])
        ;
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
        $entity  = $this->cartData->getEntity();
        $variant = $this->cartData->getVariant();

        $query = $this->cartItemRepository
            ->where('cart_id', $cart->id)
            ->where('entity_type', $entity->getMorphClass())
            ->where('entity_id', $entity->getKey())
        ;

        if (null !== $variant) {
            $query->where('variant_type', '=', $variant->getMorphClass())
                ->where('variant_id', '=', $variant->getKey())
            ;
        }

        return $query->first();
    }

    private function createCartItem(Cart $cart): CartItem
    {
        $entity  = $this->cartData->getEntity();
        $variant = $this->cartData->getVariant();

        if ($entity instanceof Product && null !== $variant) {
            $variantType = $variant->getMorphClass();
            $variantId   = $variant->getKey();
        }

        return $this->cartItemRepository
            ->create([
                'cart_id'      => $cart->id,
                'entity_type'  => $entity->getMorphClass(),
                'entity_id'    => $entity->getKey(),
                'price'        => $price = $this->getPrice(),
                'final_price'  => CartItemPriceUtility::calculateFinalPrice($price, $cart),
                'quantity'     => $this->cartData->getQuantity(),
                'variant_type' => $variantType ?? null,
                'variant_id'   => $variantId   ?? null,
            ])
        ;
    }

    private function getPrice(): float
    {
        $entity  = $this->cartData->getEntity();
        $variant = $this->cartData->getVariant();
        if ($entity instanceof Product && null !== $variant) {
            return $variant->price_percent ?? $variant->getAttribute('price');
        }

        return $entity->getAttribute('price') ?? $entity->payload['price'];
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

    private function applyCartPolicy(): AccessResponse
    {
        $policy = $this->cartData->isHidden() ? 'addHidden' : 'add';

        return Gate::inspect($policy, [Cart::class, $this->cartData->getEntity()]);
    }
}
