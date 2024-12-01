<?php

declare(strict_types = 1);

/*
 * This file is part of the LSP API and Panels projects
 *
 * Copyright (c) >= 2023 LSP
 *
 * file that was distributed with this source code.
 *
 * Feel free to edit as you please, and have fun.
 * Please follow OOP, SOLID and linux philosophy in development and becarefull about anti-patterns
 *
 * @CTO Mehrdad Dadkhah <dadkhah.ir@gmail.com>
 */

namespace App\Core\BPMS\Tests;

use App\Core\BPMS\Entities\Workflow;
use App\Core\BPMS\Enums\StatePosition;

trait WorkflowProvider
{
    protected function workflowProvider(
        int $clientVariablesCount = 2,
        string $variableValidation = 'nullable'
    ): Workflow {
        return Workflow::factory()
            ->forCreator()
            ->hasVariables(
                $clientVariablesCount,
                [
                    'display_in_client_form' => true,
                    'validation'             => $variableValidation,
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
