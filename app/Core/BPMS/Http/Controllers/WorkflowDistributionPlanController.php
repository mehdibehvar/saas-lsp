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
use App\Core\BPMS\Http\Requests\WorkflowDistributionPlanRequest;
use App\Core\BPMS\Services\DedicatedOwnerOrdination;
use App\Core\BPMS\Services\WorkflowOrdinationService;
use App\Core\General\Services\ResponseFactory\JsonResponse;

class WorkflowDistributionPlanController
{
    public function store(
        Workflow $workflow,
        WorkflowDistributionPlanRequest $request,
        WorkflowOrdinationService $assignment,
        DedicatedOwnerOrdination $ownerOrdination,
    ) {
        $workflow->distribution_plan = $request->get('distribution_plan');
        $workflow->save();

        $ownerCandidates = $request->get('owner_candidates');
        if (!empty($ownerCandidates)) {
            $assignment->assignOwnerCandidates($workflow, $ownerCandidates);
        }

        $distributionManagers = $request->get('distribution_managers');
        if (!empty($distributionManagers)) {
            $assignment->assignDistributionManagers($workflow, $distributionManagers);
        }

        $authorizedImporters = $request->get('authorized_importers');
        if (!empty($authorizedImporters)) {
            $assignment->assignAuthorizedImporters($workflow, $authorizedImporters);
        }

        $dedicatedOwners = $request->get('dedicated_owner_candidates');
        if (!empty($dedicatedOwners)) {
            $ownerOrdination->assign($workflow, $dedicatedOwners);
        }

        return JsonResponse::success('ذخیره شد.');
    }
}
