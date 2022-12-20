<?php

namespace Modules\BPM\Http\Controllers;

use App\Core\Access\Facades\AccessService;
use App\Core\User\Facades\UserService;
use App\Services\ResponseFactory\JsonResponse;
use App\Services\ResponseFactory\WebResponse;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Support\Carbon;
use Modules\BPM\Entities\Workflow\Workflow;
use Modules\BPM\Entities\Workflow\WorkflowState;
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

        $deadline = is_null($createWorkflowValidator->get('deadline')) ?: $createWorkflowValidator->get('deadline') * 3600;
        $createdWorkflow = Workflow::create([
            'name_fa' => $createWorkflowValidator->get('name_fa'),
            'name_en' => $createWorkflowValidator->get('name_en'),
            'allowed_roles' => json_encode($createWorkflowValidator->get('allowed_roles')),
            'allowed_initiators' => json_encode($createWorkflowValidator->get('allowed_initiators')),
            'created_by' => UserService::userId(),
            'deadline' => $deadline,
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

        return WebResponse::appView('module.bpm.workflow.form-edit', compact('workflow', 'roles', 'workflowStatePositionStatuses'));
    }

    public function saveWorkflowState(Request $request, Workflow $workflow)
    {
        $createWorkflowStateValidator = CreateWorkflowStateValidator::validateOrFail($request->all());

        $deadline = is_null($createWorkflowStateValidator->get('deadline')) ?: $createWorkflowStateValidator->get('deadline') * 3600;
        $createdWorkflowState = $workflow->states()->create([
            'name_en' => $createWorkflowStateValidator->get('name_en'),
            'name_fa' => $createWorkflowStateValidator->get('name_fa'),
            'color' => $createWorkflowStateValidator->get('color'),
            'icon' => implode(',', $createWorkflowStateValidator->get('icon')),
            'allowed_owners' => json_encode($createWorkflowStateValidator->get('allowed_roles')),
            'position_status' => $createWorkflowStateValidator->get('position_status')[0],
            'css_classes' => $createWorkflowStateValidator->get('css_classes'),
            'is_active' => $createWorkflowStateValidator->get('is_active') == 'on',
            'deadline' => $deadline,
        ]);

        if (!$createdWorkflowState) {
            return JsonResponse::unprocessableEntity('مرحله فرایند ایجاد نشد');
        }

        return JsonResponse::success('مرحله فرایند ایجاد شد');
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
