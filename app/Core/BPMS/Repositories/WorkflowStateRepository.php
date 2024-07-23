<?php

namespace App\Core\BPMS\Repositories;

use App\Core\BPMS\Entities\Workflow;
use App\Core\BPMS\Entities\WorkflowState;
use App\Core\BPMS\Enums\StatePosition;
use App\Repositories\BaseRepository;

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

    public function firstMiddleState(Workflow $workflow): ?WorkflowState
    {
        return $workflow
            ->states
            ->where('position', '=', StatePosition::Middle)
            ->sortBy('id')
            ->first();
    }
}
