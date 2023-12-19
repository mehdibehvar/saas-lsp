<?php

namespace App\Modules\SalesFlow\Cart\Http\Transformers\V3;

use App\Transformers\BaseTransformer;
use League\Fractal\Resource\Collection;
use League\Fractal\Resource\Item;
use App\Modules\SalesFlow\Cart\Entities\Cart;
use App\Core\User\Http\Transformers\V3\UserTransformer;
use App\Modules\SalesFlow\Cart\Http\Transformers\V3\CouponTransformer;
use App\Modules\SalesFlow\Cart\Http\Transformers\V3\ItemsTransformer;
use App\Modules\SalesFlow\Cart\Http\Transformers\V3\ShopProductItemsTransformer;
use App\Modules\SalesFlow\Cart\Http\Transformers\V3\LmsProductItemsTransformer;
use App\Modules\SalesFlow\Cart\Http\Transformers\V3\HlmsCourseItemsTransformer;
use App\Modules\SalesFlow\Payment\Http\Transformers\V3\PaymentsTransformer;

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
		'coupon_id',
		'total_price',
		'final_price',
		'items_count',
		'status',
		'source_device',
		'ip',
		'deleted_at',
		'created_at',
		'updated_at',
	];*/

    /** You can un-comment fields that want never present:
    protected array $hiddenFieldsInTransformOne = [
		'id',
		'user_id',
		'coupon_id',
		'total_price',
		'final_price',
		'items_count',
		'status',
		'source_device',
		'ip',
		'deleted_at',
		'created_at',
		'updated_at',
	];*/

    /** You can un-comment fields that want never present:
    protected array $blackListFields = [
		'id',
		'user_id',
		'coupon_id',
		'total_price',
		'final_price',
		'items_count',
		'status',
		'source_device',
		'ip',
		'deleted_at',
		'created_at',
		'updated_at',
	];*/

    public function includeUser(Cart $cart): Item
    {
        $user = $cart->user;
        return $this->item($user, new UserTransformer($this->request));
    }
    public function includeCoupon(Cart $cart): Item
    {
        $coupon = $cart->coupon;
        return $this->item($coupon, new CouponTransformer($this->request));
    }
    public function includeItems(Cart $cart): Collection
    {
        $items = $cart->items;
        return $this->collection($items, new ItemsTransformer($this->request));
    }
    public function includeShopProductItems(Cart $cart): Collection
    {
        $shopProductItems = $cart->shopProductItems;
        return $this->collection($shopProductItems, new ShopProductItemsTransformer($this->request));
    }
    public function includeLmsProductItems(Cart $cart): Collection
    {
        $lmsProductItems = $cart->lmsProductItems;
        return $this->collection($lmsProductItems, new LmsProductItemsTransformer($this->request));
    }
    public function includeHlmsCourseItems(Cart $cart): Collection
    {
        $hlmsCourseItems = $cart->hlmsCourseItems;
        return $this->collection($hlmsCourseItems, new HlmsCourseItemsTransformer($this->request));
    }
    public function includePayments(Cart $cart): Collection
    {
        $payments = $cart->payments;
        return $this->collection($payments, new PaymentsTransformer($this->request));
    }

}
