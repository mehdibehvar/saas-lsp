<?php

namespace App\Core\BPMS\Http\Controllers;

use App\Core\BPMS\Entities\FailureReason;
use App\Core\BPMS\Entities\Workflow;
use App\Core\BPMS\Validators\FailureReasonValidator;
use App\Core\General\Services\ResponseFactory\JsonResponse;
use Illuminate\Http\Request;

class WorkflowFailureReasonController
{
    public function createOrUpdate(Workflow $workflow, FailureReason $failureReason, Request $request)
    {
        $validator = FailureReasonValidator::fromRequest($request->all());
        if ($validator->hasErrors()) {
            return JsonResponse::unprocessableEntity($validator->errorsForApi()[0]);
        }

        $failureReason->workflow_id = $workflow->id;
        $failureReason->reason = $validator->get('reason');
        $failureReason->save();

        return JsonResponse::success(
            'ذخیره شد.',
            ['backUrl' => route('bpms.workflow.edit', ['workflow' => $workflow->id, 'tab' => 'failureReason'])]
        );
    }

    public function delete(Workflow $workflow, FailureReason $failureReason)
    {
        $failureReason->delete();

        return JsonResponse::success(
            'حذف شد.',
            ['backUrl' => route('bpms.workflow.edit', ['workflow' => $workflow->id, 'tab' => 'failureReason'])]
        );
    }
}
