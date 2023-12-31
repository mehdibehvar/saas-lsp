<?php

namespace App\Modules\SalesFlow\Cart\Http\Transformers\V3\Client;

use App\Transformers\BaseTransformer;
use League\Fractal\Resource\Collection;
use League\Fractal\Resource\Item;
use App\Modules\SalesFlow\Cart\Entities\Coupon;
use App\Core\User\Http\Transformers\V3\Client\UserTransformer;
use App\Modules\SalesFlow\Cart\Http\Transformers\V3\Client\CartTransformer;
use App\Modules\SalesFlow\Cart\Http\Transformers\V3\Client\CartItemTransformer;
use App\Modules\SalesFlow\Cart\Http\Transformers\V3\Client\CouponTransformer;
use App\Core\Attachment\Http\Transformers\V3\Client\AttachmentTransformer;

class CouponTransformer extends BaseTransformer
{
    protected array $availableIncludes = [
		'creator',
		'carts',
		'items',
		'ownerEntity',
		'attachments',
	];

    /** You can un-comment fields that want never present:
     protected array $hiddenFieldsInTransformMany = [
		'id',
		'creator_id',
		'label',
		'type',
		'value',
		'capacity',
		'available_count',
		'is_grouped',
		'limit_per_user',
		'apply_separately_to_all',
	];*/

    /** You can un-comment fields that want never present:
    protected array $hiddenFieldsInTransformOne = [
		'id',
		'creator_id',
		'label',
		'type',
		'value',
		'capacity',
		'available_count',
		'is_grouped',
		'limit_per_user',
		'apply_separately_to_all',
	];*/

    /** You can un-comment fields that want never present:
    protected array $blackListFields = [
		'id',
		'creator_id',
		'label',
		'type',
		'value',
		'capacity',
		'available_count',
		'is_grouped',
		'limit_per_user',
		'apply_separately_to_all',
	];*/

    public function includeCreator(Coupon $coupon): Item
    {
        $creator = $coupon->creator;

        return $this->item($creator, new UserTransformer($this->request), 'creator');
    }
    public function includeCarts(Coupon $coupon): Collection
    {
        $carts = $coupon->carts;

        return $this->collection($carts, new CartTransformer($this->request), 'carts');
    }
    public function includeItems(Coupon $coupon): Collection
    {
        $items = $coupon->items;

        return $this->collection($items, new CartItemTransformer($this->request), 'items');
    }
    public function includeOwnerEntity(Coupon $coupon): Item
    {
        $ownerEntity = $coupon->ownerEntity;

        return $this->item($ownerEntity, new CouponTransformer($this->request), 'ownerEntity');
    }
    public function includeAttachments(Coupon $coupon): Collection
    {
        $attachments = $coupon->attachments;

        return $this->collection($attachments, new AttachmentTransformer($this->request), 'attachments');
    }

}
