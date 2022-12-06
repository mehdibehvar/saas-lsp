<?php

namespace Modules\BPM\Http\Controllers\Workflow;

use App\Services\ResponseFactory\WebResponse;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Modules\BPM\Entities\Workflow\Workflow;
use Modules\BPM\Entities\Workflow\WorkflowState;
use Modules\BPM\Http\Filters\WorkflowsFilter;
use Modules\BPM\Validators\VarValidator;
use Modules\BPM\Validators\Workflow\CreateActionValidator;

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
