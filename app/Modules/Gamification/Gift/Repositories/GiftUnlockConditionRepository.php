<?php

namespace App\Modules\Gamification\Gift\Repositories;

use App\Modules\Gamification\Gift\Entities\GiftUnlockCondition;
use Prettus\Repository\Eloquent\BaseRepository;

class GiftUnlockConditionRepository extends BaseRepository
{
    protected $fieldSearchable = [
		'id' => '=',
		'gift_id' => '=',
		'event_id' => '=',
		'title' => 'like',
		'user_id_column' => 'like',
	];

    public function model()
    {
        return GiftUnlockCondition::class;
    }
}
