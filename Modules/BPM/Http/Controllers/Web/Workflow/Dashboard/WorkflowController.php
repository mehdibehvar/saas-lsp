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
        //        $this->userService->canWithForbiddenPage(['use_crm', 'manage_orders', 'manage_events', 'teacher', 'mentor']);
    }

    public function createVar(CreateVarsRequest $request, Workflow $workflow)
    {
        $vars = VarValidator::fromRequest($request->all());
        if ($vars->hasErrors()) {
            return $vars->errors();
        }

        return $workflow->addVar([
            'type' => $vars->get('type'),
            'name' => $vars->get('name'),
            'name_fa' => $vars->get('name_fa'),
            'validation' => $vars->validation(),
            'description' => $vars->get('description'),
        ])->save();
    }

    public function getVars(Request $request, Workflow $workflow)
    {
        return view('bpm::vars', compact('workflow'));
    }

}
