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

namespace App\Core\BPMS\Http\Controllers;

use App\Core\BPMS\Entities\Workflow;
use App\Core\BPMS\Http\Requests\ValidateCallConflictRequest;
use App\Core\BPMS\Mappers\TaskMapper;
use App\Core\BPMS\Services\OwnerConflictResolution\TaskAssignmentGuard;
use App\Core\General\Services\ResponseFactory\JsonResponse;

class CallConflictController
{
    public function validate(
        Workflow $workflow,
        ValidateCallConflictRequest $request,
        TaskAssignmentGuard $taskAssignmentGuard,
    ) {
        $taskData      = TaskMapper::requestMap($workflow, $request);
        $guardResponse = $taskAssignmentGuard->validate($taskData);

        if (!$guardResponse->isValid) {
            return JsonResponse::unprocessableEntity($guardResponse->message);
        }

        return JsonResponse::success('');
    }
}
