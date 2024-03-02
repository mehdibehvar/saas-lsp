<?php

namespace App\Modules\LMS\Faculty\Http\Transformers\V3\Admin;

use App\Transformers\BaseTransformer;
use League\Fractal\Resource\Collection;
use League\Fractal\Resource\Item;
use App\Modules\LMS\Faculty\Entities\ProductFaculty;
use App\Core\User\Http\Transformers\V3\Admin\UserTransformer;
use App\Modules\LMS\Product\Http\Transformers\V3\Admin\ProductTransformer;

class ProductFacultyTransformer extends BaseTransformer
{
    protected array $availableIncludes = [
		'user',
		'product',
	];

    /** You can un-comment fields that want never present:
     protected array $hiddenFieldsInTransformMany = [
		'id',
		'product_id',
		'user_id',
		'type',
		'level',
		'is_main',
		'share',
	];*/

    /** You can un-comment fields that want never present:
    protected array $hiddenFieldsInTransformOne = [
		'id',
		'product_id',
		'user_id',
		'type',
		'level',
		'is_main',
		'share',
	];*/

    /** You can un-comment fields that want never present:
    protected array $blackListFields = [
		'id',
		'product_id',
		'user_id',
		'type',
		'level',
		'is_main',
		'share',
	];*/

    public function includeUser(ProductFaculty $productFaculty): Item
    {
        $user = $productFaculty->user;

        return $this->item($user, new UserTransformer($this->request), 'user');
    }

    public function includeProduct(ProductFaculty $productFaculty): Item
    {
        $product = $productFaculty->product;

        return $this->item($product, new ProductTransformer($this->request), 'product');
    }

}
