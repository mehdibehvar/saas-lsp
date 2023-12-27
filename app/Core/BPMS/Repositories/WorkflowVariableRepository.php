<?php

namespace App\Core\BPMS\Repositories;

use App\Core\BPMS\Entities\WorkflowVariable;
use Prettus\Repository\Eloquent\BaseRepository;

class WorkflowVariableRepository extends BaseRepository
{
    protected $fieldSearchable = [
		'id' => '=',
		'workflow_id' => '=',
		'name_en' => 'like',
		'name_fa' => 'like',
		'validation' => 'like',
		'type' => 'in',
		'is_key' => 'like',
		'display_in_client_form' => 'like',
	];

    public function model()
    {
        return WorkflowVariable::class;
    }
}
