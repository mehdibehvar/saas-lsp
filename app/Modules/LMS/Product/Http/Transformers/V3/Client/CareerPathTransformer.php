<?php

namespace App\Modules\LMS\Product\Http\Transformers\V3\Client;

use App\Transformers\BaseTransformer;
use League\Fractal\Resource\Collection;
use League\Fractal\Resource\Item;
use App\Modules\LMS\Product\Entities\CareerPath;
use App\Modules\LMS\Product\Http\Transformers\V3\Client\CareerPathItemTransformer;
use App\Modules\LMS\Product\Http\Transformers\V3\Client\ProductTransformer;
use App\Core\User\Http\Transformers\V3\Client\UserTransformer;
use App\Core\Attachment\Http\Transformers\V3\Client\AttachmentTransformer;

class CareerPathTransformer extends BaseTransformer
{
    protected array $availableIncludes = [
		'careerPathItems',
		'products',
		'user',
		'createdBy',
		'attachments',
	];

    /** You can un-comment fields that want never present:
     protected array $hiddenFieldsInTransformMany = [
		'id',
		'slug',
		'name_fa',
		'name_en',
		'days_to_complete',
		'created_by',
	];*/

    /** You can un-comment fields that want never present:
    protected array $hiddenFieldsInTransformOne = [
		'id',
		'slug',
		'name_fa',
		'name_en',
		'days_to_complete',
		'created_by',
	];*/

    /** You can un-comment fields that want never present:
    protected array $blackListFields = [
		'id',
		'slug',
		'name_fa',
		'name_en',
		'days_to_complete',
		'created_by',
	];*/

    public function includeCareerPathItems(CareerPath $careerPath): Collection
    {
        $careerPathItems = $careerPath->careerPathItems;

        return $this->collection($careerPathItems, new CareerPathItemTransformer($this->request), 'careerPathItems');
    }
    public function includeProducts(CareerPath $careerPath): Collection
    {
        $products = $careerPath->products;

        return $this->collection($products, new ProductTransformer($this->request), 'products');
    }
    public function includeUser(CareerPath $careerPath): Item
    {
        $user = $careerPath->user;

        return $this->item($user, new UserTransformer($this->request), 'user');
    }
    public function includeCreatedBy(CareerPath $careerPath): Item
    {
        $createdBy = $careerPath->createdBy;

        return $this->item($createdBy, new UserTransformer($this->request), 'createdBy');
    }
    public function includeAttachments(CareerPath $careerPath): Collection
    {
        $attachments = $careerPath->attachments;

        return $this->collection($attachments, new AttachmentTransformer($this->request), 'attachments');
    }

}
