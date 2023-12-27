<?php

namespace App\Modules\LMS\Product\Repositories;

use App\Modules\LMS\Product\Entities\ProductItem;
use Prettus\Repository\Eloquent\BaseRepository;

class ProductItemRepository extends BaseRepository
{
    protected $fieldSearchable = [
		'id' => '=',
		'product_id' => '=',
		'type' => 'like',
		'title' => 'like',
		'is_demo' => 'like',
		'is_wrapper' => 'like',
		'order' => '=',
		'creator_id' => '=',
	];

    public function model()
    {
        return ProductItem::class;
    }
}
