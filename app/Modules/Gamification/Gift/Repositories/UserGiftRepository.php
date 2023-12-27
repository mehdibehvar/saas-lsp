<?php

namespace App\Modules\Gamification\Gift\Repositories;

use App\Modules\Gamification\Gift\Entities\UserGift;
use Prettus\Repository\Eloquent\BaseRepository;

class UserGiftRepository extends BaseRepository
{
    protected $fieldSearchable = [
		'id' => '=',
		'user_id' => '=',
		'gift_id' => '=',
	];

    public function model()
    {
        return UserGift::class;
    }
}
