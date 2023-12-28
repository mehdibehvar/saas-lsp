<?php

namespace App\Core\ActionLog\Repositories;

use App\Core\ActionLog\Entities\ActionLog;
use Prettus\Repository\Eloquent\BaseRepository;

class ActionLogRepository extends BaseRepository
{
    protected $fieldSearchable = [
		'id' => '=',
		'user_id' => '=',
		'entity_type' => 'like',
		'entity_id' => '=',
		'action' => 'in',
	];

    public function model()
    {
        return ActionLog::class;
    }
}
