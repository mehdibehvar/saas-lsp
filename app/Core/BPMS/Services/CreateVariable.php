<?php

namespace App\Core\BPMS\Services;

use App\Core\BPMS\DTOs\VariableDTO;
use App\Core\BPMS\Entities\WorkflowVariable;
use App\Core\BPMS\Mappers\VariableMapper;

class CreateVariable
{
    public function execute(VariableDTO $variableData): WorkflowVariable
    {
        $variable = VariableMapper::entityMap(new WorkflowVariable(), $variableData);
        $variable->save();

        return $variable;
    }
}
