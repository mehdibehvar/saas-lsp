<?php

namespace Modules\BPM\Http\Controllers\Workflow;

use App\Core\User\Facades\UserService;
use App\Services\ResponseFactory\JsonResponse;
use App\Services\ResponseFactory\WebResponse;
use Core\User\Entities\User;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Modules\BPM\Entities\Workflow\Workflow;
use Modules\BPM\Entities\Workflow\WorkflowState;
use Modules\BPM\Http\Filters\WorkflowsFilter;
use Modules\BPM\Validators\VarValidator;
use Modules\BPM\Validators\Workflow\CreateActionValidator;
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
        //TODO: Which roles should be considered as an initiator and roles

        $users = User::all();

        return WebResponse::appView('module.bpm.workflow.form-add', compact('users'));
    }

    public function save(Request $request)
    {
        $createWorkflowValidator = CreateWorkflowValidator::validateOrFail($request->all());

        $createdWorkflow = Workflow::create([
            'name_fa' => $createWorkflowValidator->get('name_fa'),
            'name_en' => $createWorkflowValidator->get('name_en'),
            'allowed_roles' => json_encode($createWorkflowValidator->get('allowed_roles')),
            'allowed_initiators' => json_encode($createWorkflowValidator->get('allowed_initiators')),
            'created_by' => UserService::userId(),
        ]);

        if (!$createdWorkflow) {
            return JsonResponse::unprocessableEntity('فرایند ایجاد نشد');
        }

        return JsonResponse::success('فرایند ایجاد شد');
    }

    public function editForm(Request $request, Workflow $workflow)
    {
        $users = User::all();

        return WebResponse::appView('module.bpm.workflow.form-edit', compact('workflow', 'users'));
    }

    public function createAction(Request $request, WorkflowState $workflowState)
    {
        $createActionValidator = CreateActionValidator::fromRequest($request->all());
        //$this->userService->canWithForbiddenPage(['use_crm', 'manage_orders', 'manage_events', 'teacher', 'mentor']);
        $actionValidatedData = $createActionValidator->all();

        $newAction = [
            'event' => $actionValidatedData['event'],
            'action' => $actionValidatedData['action'],
            'template' => $actionValidatedData['template'],
            'sendTo' => $actionValidatedData['sendTo'],
        ];

        return $workflowState->addAction($newAction)->save();
    }

    public function createVar(Request $request, Workflow $workflow)
    {
        $var = VarValidator::fromRequest($request->all());
        if ($var->hasErrors()) {
            return $var->errors();
        }

        return $workflow->addVar([
            'type' => $var->get('type'),
            'name' => $var->get('name'),
            'name_fa' => $var->get('name_fa'),
            'validation' => $var->validation(),
            'description' => $var->get('description'),
        ])->save();
    }

    public function getVars(Request $request, Workflow $workflow)
    {
        $this->userService->canWithForbiddenPage(['use_crm', 'manage_orders', 'manage_events', 'teacher', 'mentor']);

        return view('bpm::vars', compact('workflow'));
    }
}
