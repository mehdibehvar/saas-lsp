<?php

namespace App\Modules\Gamification\Gift\Repositories;

use App\Modules\Gamification\Gift\Entities\Gift;
use Prettus\Repository\Eloquent\BaseRepository;

class GiftRepository extends BaseRepository
{
    protected $fieldSearchable = [
		'id' => '=',
		'title' => 'like',
		'price_value' => 'like',
		'access_mode' => 'in',
		'gift_type' => 'in',
		'is_active' => 'like',
	];

    public function model()
    {
        return Gift::class;
    }
}
