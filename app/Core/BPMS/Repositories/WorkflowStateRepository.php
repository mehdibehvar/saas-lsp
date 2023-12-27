<?php

namespace App\Core\BPMS\Repositories;

use App\Core\BPMS\Entities\WorkflowState;
use Prettus\Repository\Eloquent\BaseRepository;

class WorkflowStateRepository extends BaseRepository
{
    protected $fieldSearchable = [
		'id' => '=',
		'workflow_id' => '=',
		'position' => 'in',
		'name_en' => 'like',
		'name_fa' => 'like',
		'is_active' => 'like',
		'order' => 'like',
	];

    public function model()
    {
        return WorkflowState::class;
    }
}
