<?php

namespace App\Core\BPMS\Shared\Http\Controllers;

use App\Core\Access\Facades\AccessService;
use App\Core\BPMS\Shared\Entities\Workflow\Workflow;
use App\Core\BPMS\Shared\Entities\Workflow\WorkflowState;
use App\Core\BPMS\Shared\Enums\ChartEntities;
use App\Core\BPMS\Shared\Enums\ReportType;
use App\Core\BPMS\Shared\Enums\WorkflowType;
use App\Core\User\Facades\UserService;
use App\Core\General\Services\ResponseFactory\JsonResponse;
use App\Core\General\Services\ResponseFactory\WebResponse;
use App\Modules\HR\Shared\Entities\Position;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use App\Core\BPMS\Shared\Enums\WorkflowStateActionType;
use App\Core\BPMS\Shared\Enums\WorkflowStateEventSendTo;
use App\Core\BPMS\Shared\Enums\WorkflowStateEventType;
use App\Core\BPMS\Shared\Enums\WorkflowStatePositionStatusType;
use App\Core\BPMS\Shared\Http\Filters\WorkflowsFilter;
use App\Core\BPMS\Shared\Validators\Workflow\VarValidator;
use App\Core\BPMS\Shared\Validators\Workflow\CreateActionValidator;
use App\Core\BPMS\Shared\Validators\Workflow\CreateWorkflowValidator;

class WorkflowController extends Controller
{
    public function list(Request $request)
    {
        $workflowsFilter = new WorkflowsFilter();
        $workflows = $workflowsFilter
            ->with(['states'])
            ->search($request->get('search-keyword'))
            ->paginate(config('pagination.default_per_page'));

        return WebResponse::view('modules.bpms.workflow.list', compact('workflows'));
    }

    public function addForm(Request $request)
    {
        $roles = Position::all();
        $workflowType = WorkflowType::persianList();

        return WebResponse::view('modules.bpms.workflow.form-add', compact('roles', 'workflowType'));
    }

    public function createOrUpdate(Request $request)
    {
        $createWorkflowValidator = CreateWorkflowValidator::validateOrFail($request->all());

        $timeout = is_null($createWorkflowValidator->get('timeout')) ?: $createWorkflowValidator->get('timeout') * 3600;

        $data = [
            'type'=> $createWorkflowValidator->get('workflow'),
            'name_fa' => $createWorkflowValidator->get('name_fa'),
            'name_en' => $createWorkflowValidator->get('name_en'),
            'allowed_roles' => json_encode($createWorkflowValidator->get('allowed_roles')),
            'allowed_initiators' => json_encode($createWorkflowValidator->get('allowed_initiators')),
            'created_by' => UserService::userId(),
            'timeout' => $timeout,
        ];

        $workflow = Workflow::findByName($data['name_en'], $data['name_fa']);
        $responseMsg = '';

        if ($request->isMethod('post') and !$workflow) {
            $workflow = Workflow::create($data);
            $responseMsg = 'فرایند ایجاد شد';
        } elseif ($request->isMethod('put') and $workflow) {
            $workflow->update($data);
            $responseMsg = 'فرایند بروزرسانی شد';
        }

        foreach ((array)$createWorkflowValidator->get('failure_reason') as $failureReason) {
            $workflow->addFailureReason($failureReason);
        }

        $workflow->save();

        return JsonResponse::success($responseMsg);
    }

    public function editForm(Request $request, Workflow $workflow)
    {
        $roles = Position::all();

        $workflowStatePositionStatuses = WorkflowStatePositionStatusType::cases();
        $workflowStateEventsType = WorkflowStateEventType::cases();
        $workflowStateActionsType = WorkflowStateActionType::cases();
        $workflowStateEventSendTo = WorkflowStateEventSendTo::cases();
        $reportTypes = ReportType::cases();
        $chartEntities = ChartEntities::cases();

//        $notificationTemplates = NotificationTemplate::all();

        return WebResponse::view('modules.bpms.workflow.form-edit', compact(
                'workflow',
                'roles',
                'workflowStatePositionStatuses',
                'workflowStateEventsType',
                'workflowStateActionsType',
                'workflowStateEventSendTo',
//                'notificationTemplates',
                'reportTypes',
                'chartEntities'
            )
        );
    }

    public function createAction(Request $request, WorkflowState $workflowState)
    {
        $createActionValidator = CreateActionValidator::fromRequest($request->all());

        $actionValidatedData = $createActionValidator->all();

        $newAction = [
            'event' => $actionValidatedData['event'],
            'action' => $actionValidatedData['action'],
            'template' => $actionValidatedData['template'],
            'sendTo' => $actionValidatedData['sendTo'],
        ];

        return $workflowState->addAction($newAction)->save();
    }

    public function addVar(Request $request, Workflow $workflow)
    {
        $varValidator = VarValidator::validateOrFail($request->all());
        if ($varValidator->hasErrors()) {
            return $varValidator->errors();
        }

        $createdVar = $workflow->addVar([
            'type' => $varValidator->get('type'),
            'name_fa' => $varValidator->get('name_fa'),
            'name_en' => $varValidator->get('name_en'),
            'validation' => $varValidator->validation(),
            'description' => $varValidator->get('description'),
        ])->save();

        if (!$createdVar) {
            return JsonResponse::unprocessableEntity('متغیر ایجاد نشد');
        }

        return JsonResponse::success('متغیر ایجاد شد');
    }
}
