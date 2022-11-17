<?php

namespace Modules\BPM\Http\Controllers\Web\Workflow\Dashboard;

use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Modules\BPM\Entities\Workflow\Workflow;
use Modules\BPM\Entities\Workflow\WorkflowState;
use Modules\BPM\Enums\ActionType;
use Modules\BPM\Enums\EventType;
use Modules\BPM\Validators\VarValidator;
use Services\User\UserService;

class WorkflowController extends Controller
{
    public function __construct(private UserService $userService)
    {
        //$this->userService->canWithForbiddenPage(['use_crm', 'manage_orders', 'manage_events', 'teacher', 'mentor']);
    }

    public function createAction(Request $request, WorkflowState $workflowState)
    {
        $eventType = EventType::tryFrom($request->get('eventType'));
        if (!$eventType) {
            return false;
        }

        $actionType = ActionType::tryFrom($request->get('actionType'));
        if (!$actionType) {
            return false;
        }

        $newAction = [
            'event' => $eventType,
            'action' => $actionType,
            'template' => '',
            'sendTo' => 1,
        ];
        $workflowState->addAction($newAction);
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
