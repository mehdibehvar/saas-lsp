<?php

namespace App\Core\BPMS\Services;

use App\Core\BPMS\DTOs\VariableDTO;
use App\Core\BPMS\Entities\WorkflowVariable;
use App\Core\BPMS\Mappers\VariableMapper;

class UpdateVariable
{
    public function execute(WorkflowVariable $variable, VariableDTO $variableData): WorkflowVariable
    {
        $variable = VariableMapper::entityMap($variable, $variableData);
        $variable->save();

        return $variable;
    }
}
