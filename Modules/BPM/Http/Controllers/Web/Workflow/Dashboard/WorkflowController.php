<?php

namespace Modules\BPM\Http\Controllers\Web\Workflow\Dashboard;

use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Modules\BPM\Entities\Workflow\Workflow;
use Modules\BPM\Http\Requests\Web\Workflow\Dashboard\CreateVarsRequest;
use Modules\BPM\Validators\VarValidator;
use Services\User\UserService;

class WorkflowController extends Controller
{
    public function __construct(private UserService $userService)
    {
        //$this->userService->canWithForbiddenPage(['use_crm', 'manage_orders', 'manage_events', 'teacher', 'mentor']);
    }

    public function createAction()
    {

    }

    public function createVar(CreateVarsRequest $request, Workflow $workflow)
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
