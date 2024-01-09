<?php

namespace App\Core\BPMS\Repositories;

use App\Core\BPMS\Entities\Task;
use App\Repositories\BaseRepository;

class TaskRepository extends BaseRepository
{
    protected $fieldSearchable = [
		'id' => '=',
		'current_state_position' => 'in',
		'priority' => 'in',
	];

    public function model()
    {
        return Task::class;
    }
}
