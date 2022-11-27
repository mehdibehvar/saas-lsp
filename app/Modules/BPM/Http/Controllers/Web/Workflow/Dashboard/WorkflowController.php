<?php

namespace Modules\BPM\Http\Controllers\Web\Workflow\Dashboard;

use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Modules\BPM\Entities\Workflow\Workflow;
use Modules\BPM\Entities\Workflow\WorkflowState;
use Modules\BPM\Enums\ActionType;
use Modules\BPM\Enums\EventType;
use Modules\BPM\Validators\VarValidator;
use Modules\BPM\Validators\Workflow\CreateActionValidator;
use Services\User\UserService;

class WorkflowController extends Controller
{
    public function __construct(private UserService $userService)
    {
        //$this->userService->canWithForbiddenPage(['use_crm', 'manage_orders', 'manage_events', 'teacher', 'mentor']);
    }

    public function createAction(Request $request, WorkflowState $workflowState)
    {
        $createActionValidator = CreateActionValidator::fromRequest($request->all());
        if($createActionValidator->hasErrors()){
            return $createActionValidator->errors();
        }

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
