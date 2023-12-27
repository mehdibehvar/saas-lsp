<?php

namespace App\Modules\LMS\QC\Http\Transformers\V3\Client;

use App\Transformers\BaseTransformer;
use League\Fractal\Resource\Collection;
use League\Fractal\Resource\Item;
use App\Modules\LMS\QC\Entities\Review;
use App\Core\User\Http\Transformers\V3\Client\UserTransformer;
use App\Modules\LMS\Product\Http\Transformers\V3\Client\ProductTransformer;
use App\Modules\LMS\Product\Http\Transformers\V3\Client\ProductItemTransformer;
use App\Modules\LMS\QC\Http\Transformers\V3\Client\ReviewTransformer;

class ReviewTransformer extends BaseTransformer
{
    protected array $availableIncludes = [
		'user',
		'product',
		'productItem',
		'parent',
	];

    /** You can un-comment fields that want never present:
     protected array $hiddenFieldsInTransformMany = [
		'id',
		'user_id',
		'status',
	];*/

    /** You can un-comment fields that want never present:
    protected array $hiddenFieldsInTransformOne = [
		'id',
		'user_id',
		'status',
	];*/

    /** You can un-comment fields that want never present:
    protected array $blackListFields = [
		'id',
		'user_id',
		'status',
	];*/

    public function includeUser(Review $review): Item
    {
        $user = $review->user;

        return $this->item($user, new UserTransformer($this->request), 'user');
    }
    public function includeProduct(Review $review): Item
    {
        $product = $review->product;

        return $this->item($product, new ProductTransformer($this->request), 'product');
    }
    public function includeProductItem(Review $review): Item
    {
        $productItem = $review->productItem;

        return $this->item($productItem, new ProductItemTransformer($this->request), 'productItem');
    }
    public function includeParent(Review $review): Item
    {
        $parent = $review->parent;

        return $this->item($parent, new ReviewTransformer($this->request), 'parent');
    }

}
