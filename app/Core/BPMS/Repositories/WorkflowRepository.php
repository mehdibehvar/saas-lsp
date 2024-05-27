<?php

namespace App\Core\BPMS\Repositories;

use App\Core\BPMS\DTOs\TaskDTO;
use App\Core\BPMS\Entities\Workflow;
use App\Repositories\BaseRepository;

class WorkflowRepository extends BaseRepository
{
    protected $fieldSearchable = [
        'id' => '=',
        'created_by' => '=',
        'type' => 'in',
        'name_en' => 'like',
        'name_fa' => 'like',
        'is_default' => 'like',
        'prevent_duplicates' => 'like',
        'merge_finals_in_one_column' => 'like',
    ];

    public function model()
    {
        return Workflow::class;
    }
}
