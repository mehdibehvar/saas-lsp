<?php

namespace App\Modules\SalesFlow\Cart\Repositories;

use App\Modules\SalesFlow\Cart\Entities\Coupon;
use Prettus\Repository\Eloquent\BaseRepository;

class CouponRepository extends BaseRepository
{
    protected $fieldSearchable = [
		'id' => '=',
		'creator_id' => '=',
		'label' => 'like',
		'type' => 'in',
		'value' => 'like',
		'capacity' => 'like',
		'available_count' => 'like',
		'is_grouped' => 'like',
		'limit_per_user' => 'like',
		'apply_separately_to_all' => 'like',
	];

    public function model()
    {
        return Coupon::class;
    }
}
