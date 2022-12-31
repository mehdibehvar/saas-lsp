<?php

namespace Modules\BPM\Http\Controllers;

use App\Core\Access\Facades\AccessService;
use App\Core\NotificationTemplate\Entities\NotificationTemplate;
use App\Core\User\Facades\UserService;
use App\Services\ResponseFactory\JsonResponse;
use App\Services\ResponseFactory\WebResponse;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Modules\BPM\Entities\Workflow\Workflow;
use Modules\BPM\Entities\Workflow\WorkflowState;
use Modules\BPM\Enums\ChartEntities;
use Modules\BPM\Enums\ReportType;
use Modules\BPM\Enums\WorkflowStateActionType;
use Modules\BPM\Enums\WorkflowStateEventSendTo;
use Modules\BPM\Enums\WorkflowStateEventType;
use Modules\BPM\Enums\WorkflowStatePositionStatusType;
use Modules\BPM\Http\Filters\WorkflowsFilter;
use Modules\BPM\Validators\Workflow\VarValidator;
use Modules\BPM\Validators\Workflow\CreateActionValidator;
use Modules\BPM\Validators\Workflow\CreateWorkflowStateValidator;
use Modules\BPM\Validators\Workflow\CreateWorkflowValidator;

class WorkflowController extends Controller
{
    public function list(Request $request)
    {
        $workflowsFilter = new WorkflowsFilter();
        $workflows = $workflowsFilter
            ->with(['states'])
            ->search($request->get('search-keyword'))
            ->paginate(config('pagination.default_per_page'));

        return WebResponse::appView('module.bpm.workflow.list', compact('workflows'));
    }

    public function addForm(Request $request)
    {
        $roles = AccessService::roles();

        return WebResponse::appView('module.bpm.workflow.form-add', compact('roles'));
    }

    public function save(Request $request)
    {
        $createWorkflowValidator = CreateWorkflowValidator::validateOrFail($request->all());

        $timeout = is_null($createWorkflowValidator->get('timeout')) ?: $createWorkflowValidator->get('timeout') * 3600;
        $createdWorkflow = Workflow::create([
            'name_fa' => $createWorkflowValidator->get('name_fa'),
            'name_en' => $createWorkflowValidator->get('name_en'),
            'allowed_roles' => json_encode($createWorkflowValidator->get('allowed_roles')),
            'allowed_initiators' => json_encode($createWorkflowValidator->get('allowed_initiators')),
            'created_by' => UserService::userId(),
            'timeout' => $timeout,
        ]);

        if (!$createdWorkflow) {
            return JsonResponse::unprocessableEntity('فرایند ایجاد نشد');
        }

        return JsonResponse::success('فرایند ایجاد شد');
    }

    public function editForm(Request $request, Workflow $workflow)
    {
        $roles = AccessService::roles();

        $workflowStatePositionStatuses = WorkflowStatePositionStatusType::cases();
        $workflowStateEventsType = WorkflowStateEventType::cases();
        $workflowStateActionsType = WorkflowStateActionType::cases();
        $workflowStateEventSendTo = WorkflowStateEventSendTo::cases();
        $reportTypes = ReportType::cases();
        $chartEntities = ChartEntities::cases();

        $notificationTemplates = NotificationTemplate::all();

        return WebResponse::appView('module.bpm.workflow.form-edit', compact(
                'workflow',
                'roles',
                'workflowStatePositionStatuses',
                'workflowStateEventsType',
                'workflowStateActionsType',
                'workflowStateEventSendTo',
                'notificationTemplates',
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
