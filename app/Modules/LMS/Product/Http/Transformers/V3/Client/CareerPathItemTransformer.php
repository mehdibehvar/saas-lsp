<?php

namespace App\Modules\LMS\Product\Http\Transformers\V3\Client;

use App\Transformers\BaseTransformer;
use League\Fractal\Resource\Collection;
use League\Fractal\Resource\Item;
use App\Modules\LMS\Product\Entities\CareerPathItem;
use App\Modules\LMS\Product\Http\Transformers\V3\Client\ProductTransformer;
use App\Modules\LMS\Product\Http\Transformers\V3\Client\CareerPathTransformer;

class CareerPathItemTransformer extends BaseTransformer
{
    protected array $availableIncludes = [
		'product',
		'careerPath',
	];

    /** You can un-comment fields that want never present:
     protected array $hiddenFieldsInTransformMany = [
		'id',
		'career_path_id',
		'item_type',
		'item_id',
		'ord',
	];*/

    /** You can un-comment fields that want never present:
    protected array $hiddenFieldsInTransformOne = [
		'id',
		'career_path_id',
		'item_type',
		'item_id',
		'ord',
	];*/

    /** You can un-comment fields that want never present:
    protected array $blackListFields = [
		'id',
		'career_path_id',
		'item_type',
		'item_id',
		'ord',
	];*/

    public function includeProduct(CareerPathItem $careerPathItem): Item
    {
        $product = $careerPathItem->product;

        return $this->item($product, new ProductTransformer($this->request), 'product');
    }
    public function includeCareerPath(CareerPathItem $careerPathItem): Item
    {
        $careerPath = $careerPathItem->careerPath;

        return $this->item($careerPath, new CareerPathTransformer($this->request), 'careerPath');
    }

}
