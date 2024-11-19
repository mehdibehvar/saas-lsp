<?php

namespace App\Core\BPMS\Tests;

use App\Core\BPMS\Entities\Workflow;
use App\Core\BPMS\Enums\StatePosition;
use Tests\APITestBase;

class WorkflowTestBase extends APITestBase
{
    protected function workflowProvider(int $clientVariablesCount, string $variableValidation = 'nullable'): Workflow
    {
        return Workflow::factory()
            ->forCreator()
            ->hasVariables(
                $clientVariablesCount,
                [
                    'display_in_client_form' => true,
                    'validation' => $variableValidation,
                ]
           )
            ->hasVariables(
                2,
                [
                    'display_in_client_form' => false,
                ]
            )
            ->hasStates(
                1,
                [
                    'position' => StatePosition::Start,
                ]
            )
            ->create()
        ;
    }
}
