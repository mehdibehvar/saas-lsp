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

namespace App\Core\BPMS\Services\TaskOwnerUpdater;

use App\Core\BPMS\Entities\Workflow;
use App\Core\General\Contracts\Exceptions\TechnicalException;

class OwnerUpdaterException extends TechnicalException
{
    public static function TaskNotBeenLocked(): self
    {
        return new self('The task has not been locked.');
    }

    public static function workflowDoesNotHaveStartState(Workflow $workflow): self
    {
        return new self("Workflow {$workflow->name_en} does not have a start position state.");
    }

    public static function workflowDoesNotHaveMiddleState(Workflow $workflow): self
    {
        return new self("Workflow {$workflow->name_en} does not have a middle state.");
    }
}
