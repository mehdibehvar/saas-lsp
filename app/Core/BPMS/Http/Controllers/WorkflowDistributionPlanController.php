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
use App\Core\BPMS\Exceptions\WorkflowAssignmentException;
use App\Core\BPMS\Http\Requests\WorkflowDistributionPlanRequest;
use App\Core\BPMS\Services\WorkflowAssignmentService;
use App\Core\General\Services\ResponseFactory\JsonResponse;

class WorkflowDistributionPlanController
{
    public function store(
        Workflow $workflow,
        WorkflowDistributionPlanRequest $request,
        WorkflowAssignmentService $assignmentService
    ) {
        $workflow->distribution_plan = $request->get('distribution_plan');
        $workflow->save();

        try {
            $assignmentService->assignment(
                $workflow,
                $request->get('owner_candidates') ?? [],
                $request->get('distribution_managers') ?? [],
                $request->get('authorized_importers') ?? [],
                $request->get('dedicated_owner_candidates') ?? [],
            );
        } catch (WorkflowAssignmentException $exception) {
            return JsonResponse::unprocessableEntity($exception->getMessage());
        }

        return JsonResponse::success('ذخیره شد.');
    }
}
