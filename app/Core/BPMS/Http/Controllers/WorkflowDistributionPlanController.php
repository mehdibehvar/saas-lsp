<?php

namespace App\Core\BPMS\Http\Controllers;

use App\Core\BPMS\Entities\Workflow;
use App\Core\General\Services\ResponseFactory\JsonResponse;
use Illuminate\Http\Request;

class WorkflowDistributionPlanController
{
    public function store(Workflow $workflow, Request $request)
    {
        $workflow->distribution_plan = $request->get('distribution_plan');
        $workflow->expiration_days = $request->get('expiration_days');
        $workflow->save();

        return JsonResponse::success('ذخیره شد.');
    }
}
