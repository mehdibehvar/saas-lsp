<?php

namespace App\Modules\LMS\QC\Http\Transformers\V3\Client;

use App\Modules\LMS\QC\Enums\ReviewType;
use App\Transformers\BaseTransformer;
use League\Fractal\Resource\Collection;
use League\Fractal\Resource\Item;
use App\Modules\LMS\QC\Entities\Review;
use App\Core\User\Http\Transformers\V3\Client\SafeUserTransformer;
use App\Modules\LMS\Product\Http\Transformers\V3\Client\ProductTransformer;
use App\Modules\LMS\Product\Http\Transformers\V3\Client\ProductItemTransformer;

class ReviewTransformer extends BaseTransformer
{
    protected array $availableIncludes = [
		'user',
		'entity',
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

        return $this->item($user, new SafeUserTransformer($this->request), 'user');
    }

    public function includeEntity(Review $review): Item
    {
        $entity = $review->entity;

        if ($review->entity_type === ReviewType::ItemReview->getMorphClass()) {
            return $this->item($entity, new ProductItemTransformer($this->request), 'entity');
        }

        return $this->item($entity, new ProductTransformer($this->request), 'entity');
    }

    public function includeParent(Review $review): Item
    {
        $parent = $review->parent;

        return $this->item($parent, new ReviewTransformer($this->request), 'parent');
    }

}
