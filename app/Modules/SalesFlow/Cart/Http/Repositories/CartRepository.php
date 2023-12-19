<?php

namespace App\Modules\SalesFlow\Cart\Http\Repositories;

use App\Modules\SalesFlow\Cart\Entities\Cart;
use Prettus\Repository\Eloquent\BaseRepository;

class CartRepository extends BaseRepository
{
    protected $fieldSearchable = [
		'id' => '=',
		'user_id' => '=',
		'coupon_id' => '=',
		'total_price' => 'like',
		'final_price' => 'like',
		'items_count' => 'like',
		'status' => 'in',
		'source_device' => 'in',
		'ip' => 'like',
		'deleted_at' => 'like',
		'created_at' => 'like',
		'updated_at' => 'like',
	];

    public function model()
    {
        return Cart::class;
    }
}
