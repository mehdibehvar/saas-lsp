<?php

namespace App\Core\BPMS\Shared\Http\Controllers;

use App\Core\BPMS\Shared\Entities\Workflow\Workflow;
use App\Core\BPMS\Shared\Entities\Workflow\WorkflowState;
use App\Core\General\Services\ResponseFactory\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use App\Core\BPMS\Shared\Validators\Workflow\CreateActionValidator;
use App\Core\BPMS\Shared\Validators\Workflow\CreateWorkflowStateValidator;

class WorkflowStateController extends Controller
{
    public function show(Request $request, WorkflowState $workflowState)
    {
        return JsonResponse::success('', $workflowState->toArray());
    }

    public function save(Request $request, Workflow $workflow)
    {
        $createWorkflowStateValidator = CreateWorkflowStateValidator::validateOrFail($request->all());

        $timeout = is_null($createWorkflowStateValidator->get('timeout')) ?: $createWorkflowStateValidator->get('timeout') * 3600;
        $createdWorkflowState = $workflow->states()->create([
            'name_en' => $createWorkflowStateValidator->get('name_en'),
            'name_fa' => $createWorkflowStateValidator->get('name_fa'),
            'color' => $createWorkflowStateValidator->get('color'),
            'icon' => implode(',', $createWorkflowStateValidator->get('icon')),
            'allowed_owners' => json_encode($createWorkflowStateValidator->get('allowed_roles')),
            'position_status' => $createWorkflowStateValidator->get('position_status')[0],
            'css_classes' => $createWorkflowStateValidator->get('css_classes'),
            'is_active' => $createWorkflowStateValidator->get('is_active') == 'on',
            'timeout' => $timeout,
        ]);

        if (!$createdWorkflowState) {
            return JsonResponse::unprocessableEntity('مرحله فرایند ایجاد نشد');
        }

        return JsonResponse::success('مرحله فرایند ایجاد شد');
    }

    public function addAction(Request $request, WorkflowState $workflowState)
    {
        $createActionValidator = CreateActionValidator::validateOrFail($request->all());

        try {
            $workflowState->addAction($createActionValidator->all())->save();
        }catch (\Exception $exception){
            return JsonResponse::unprocessableEntity($exception->getMessage());
        }

        return JsonResponse::successfullyCreated('اقدامک ایجاد شد');
    }
}
