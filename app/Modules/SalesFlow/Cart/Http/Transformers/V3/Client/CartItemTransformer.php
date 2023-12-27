<?php

namespace App\Modules\SalesFlow\Cart\Http\Transformers\V3\Client;

use App\Transformers\BaseTransformer;
use League\Fractal\Resource\Collection;
use League\Fractal\Resource\Item;
use App\Modules\SalesFlow\Cart\Entities\CartItem;
use App\Modules\SalesFlow\Cart\Http\Transformers\V3\Client\CartItemTransformer;
use App\Modules\SalesFlow\Cart\Http\Transformers\V3\Client\CartTransformer;
use App\Modules\SalesFlow\Cart\Http\Transformers\V3\Client\CouponTransformer;
use App\Modules\SalesFlow\Cart\Http\Transformers\V3\Client\AdditiveTransformer;

class CartItemTransformer extends BaseTransformer
{
    protected array $availableIncludes = [
		'entity',
		'variant',
		'cart',
		'coupon',
		'additive',
	];

    /** You can un-comment fields that want never present:
     protected array $hiddenFieldsInTransformMany = [
		'id',
		'cart_id',
		'price',
		'final_price',
		'quantity',
	];*/

    /** You can un-comment fields that want never present:
    protected array $hiddenFieldsInTransformOne = [
		'id',
		'cart_id',
		'price',
		'final_price',
		'quantity',
	];*/

    /** You can un-comment fields that want never present:
    protected array $blackListFields = [
		'id',
		'cart_id',
		'price',
		'final_price',
		'quantity',
	];*/

    public function includeEntity(CartItem $cartItem): Item
    {
        $entity = $cartItem->entity;

        return $this->item($entity, new CartItemTransformer($this->request), 'entity');
    }
    public function includeVariant(CartItem $cartItem): Item
    {
        $variant = $cartItem->variant;

        return $this->item($variant, new CartItemTransformer($this->request), 'variant');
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

}
