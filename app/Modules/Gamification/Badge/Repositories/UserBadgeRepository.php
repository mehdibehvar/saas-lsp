<?php

namespace App\Modules\Gamification\Badge\Repositories;

use App\Modules\Gamification\Badge\Entities\UserBadge;
use Prettus\Repository\Eloquent\BaseRepository;

class UserBadgeRepository extends BaseRepository
{
    protected $fieldSearchable = [
		'id' => '=',
		'user_id' => '=',
	];

    public function model()
    {
        return UserBadge::class;
    }
}
