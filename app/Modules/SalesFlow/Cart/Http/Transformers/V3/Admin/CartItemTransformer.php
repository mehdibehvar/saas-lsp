<?php

namespace App\Modules\SalesFlow\Cart\Http\Transformers\V3\Admin;

use App\Modules\LMS\Product\Http\Transformers\V3\Admin\ProductTransformer;
use App\Modules\SalesFlow\Cart\Entities\CartItem;
use App\Transformers\BaseTransformer;
use App\Transformers\PriceTransformer;
use League\Fractal\Resource\Item;

class CartItemTransformer extends BaseTransformer
{
    protected array $availableIncludes = [
		'entity',
		'variant',
		'cart',
		'coupon',
		'additive',
	];

    protected array $fieldsTransformer = [
        'final_price' => PriceTransformer::class,
        'price' => PriceTransformer::class,
    ];

    protected array $additionalFields = [
        'entity_title',
    ];

    public function includeEntity(CartItem $cartItem): Item
    {
        $entity = $cartItem->entity;

        return $this->item($entity, new ProductTransformer($this->request), 'entity');
    }

    public function includeCart(CartItem $cartItem): Item
    {
        $cart = $cartItem->cart;

        return $this->item($cart, new CartTransformer($this->request), 'cart');
    }

    public function includeCoupon(CartItem $cartItem): Item
    {
        $coupon = $cartItem->coupon;

        return $this->item($coupon, new CouponTransformer($this->request), 'coupon');
    }

    public function includeAdditive(CartItem $cartItem): Item
    {
        $additive = $cartItem->additive;

        return $this->item($additive, new AdditiveTransformer($this->request), 'additive');
    }

    public function addEntityTitle($model): ?string
    {
        return $model->entity_title;
    }
}
