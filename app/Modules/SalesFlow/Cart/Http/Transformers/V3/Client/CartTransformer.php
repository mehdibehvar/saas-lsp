<?php

namespace App\Modules\SalesFlow\Cart\Http\Transformers\V3\Client;

use App\Transformers\BaseTransformer;
use League\Fractal\Resource\Collection;
use League\Fractal\Resource\Item;
use App\Modules\SalesFlow\Cart\Entities\Cart;
use App\Core\User\Http\Transformers\V3\Client\SafeUserTransformer;
use App\Modules\SalesFlow\Cart\Http\Transformers\V3\Client\CouponTransformer;
use App\Modules\SalesFlow\Cart\Http\Transformers\V3\Client\CartItemTransformer;
use App\Modules\SalesFlow\Payment\Http\Transformers\V3\Client\PaymentTransformer;

class CartTransformer extends BaseTransformer
{
    protected array $availableIncludes = [
		'user',
		'coupon',
		'items',
		'shopProductItems',
		'lmsProductItems',
		'hlmsCourseItems',
		'payments',
	];

    /** You can un-comment fields that want never present:
     protected array $hiddenFieldsInTransformMany = [
		'id',
		'user_id',
		'items_count',
		'status',
		'source_device',
		'ip',
	];*/

    /** You can un-comment fields that want never present:
    protected array $hiddenFieldsInTransformOne = [
		'id',
		'user_id',
		'items_count',
		'status',
		'source_device',
		'ip',
	];*/

    /** You can un-comment fields that want never present:
    protected array $blackListFields = [
		'id',
		'user_id',
		'items_count',
		'status',
		'source_device',
		'ip',
	];*/

    public function includeUser(Cart $cart): Item
    {
        $user = $cart->user;

        return $this->item($user, new SafeUserTransformer($this->request), 'user');
    }

    public function includeCoupon(Cart $cart): Item
    {
        $coupon = $cart->coupon;

        return $this->item($coupon, new CouponTransformer($this->request), 'coupon');
    }

    public function includeItems(Cart $cart): Collection
    {
        $items = $cart->items;

        return $this->collection($items, new CartItemTransformer($this->request), 'items');
    }

    public function includeShopProductItems(Cart $cart): Collection
    {
        $shopProductItems = $cart->shopProductItems;

        return $this->collection($shopProductItems, new CartItemTransformer($this->request), 'shopProductItems');
    }

    public function includeLmsProductItems(Cart $cart): Collection
    {
        $lmsProductItems = $cart->lmsProductItems;

        return $this->collection($lmsProductItems, new CartItemTransformer($this->request), 'lmsProductItems');
    }

    public function includeHlmsCourseItems(Cart $cart): Collection
    {
        $hlmsCourseItems = $cart->hlmsCourseItems;

        return $this->collection($hlmsCourseItems, new CartItemTransformer($this->request), 'hlmsCourseItems');
    }

    public function includePayments(Cart $cart): Collection
    {
        $payments = $cart->payments;

        return $this->collection($payments, new PaymentTransformer($this->request), 'payments');
    }

}
