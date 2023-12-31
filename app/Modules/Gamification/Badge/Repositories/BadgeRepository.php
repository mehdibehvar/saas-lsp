<?php

namespace App\Modules\Gamification\Badge\Repositories;

use App\Modules\Gamification\Badge\Entities\Badge;
use Prettus\Repository\Eloquent\BaseRepository;

class BadgeRepository extends BaseRepository
{
    protected $fieldSearchable = [
		'id' => '=',
		'name_en' => 'like',
		'name_fa' => 'like',
		'icon_url' => 'like',
		'is_active' => 'like',
		'badge_group' => 'like',
		'order_in_group' => 'like',
	];

    public function model()
    {
        return Badge::class;
    }
}
