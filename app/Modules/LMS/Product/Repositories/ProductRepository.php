<?php

namespace App\Modules\LMS\Product\Repositories;

use App\Modules\LMS\Product\Entities\Product;
use Prettus\Repository\Eloquent\BaseRepository;

class ProductRepository extends BaseRepository
{
    protected $fieldSearchable = [
		'id' => '=',
		'type' => 'like',
		'age_range' => 'in',
		'support_type' => 'in',
		'slug' => 'like',
		'title' => 'like',
		'starts_at' => 'like',
		'category_id' => '=',
		'pre_reqs' => 'like',
		'tags' => 'like',
		'estimated_time' => 'like',
		'price' => '=',
		'max_discount_percent' => 'like',
		'status' => 'like',
		'is_on_sale' => 'like',
		'required_interview' => 'like',
		'use_streaming' => 'like',
		'creator_id' => '=',
	];

    public function model()
    {
        return Product::class;
    }
}
