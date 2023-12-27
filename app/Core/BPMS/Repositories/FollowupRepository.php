<?php

namespace App\Core\BPMS\Repositories;

use App\Core\BPMS\Entities\Followup;
use Prettus\Repository\Eloquent\BaseRepository;

class FollowupRepository extends BaseRepository
{
    protected $fieldSearchable = [
		'id' => '=',
		'task_id' => '=',
		'type' => 'in',
	];

    public function model()
    {
        return Followup::class;
    }
}
