<?php

namespace Modules\BPM\Http\Controllers\Web\Workflow\Dashboard;

use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Modules\BPM\DTOs\VarsValueObject;
use Modules\BPM\Entities\Workflow\Workflow;
use Modules\BPM\Http\Requests\Web\Workflow\Dashboard\CreateVarsRequest;
use Services\User\UserService;

class WorkflowController extends Controller
{
    public function __construct(private UserService $userService)
    {
//        $this->userService->canWithForbiddenPage(['use_crm', 'manage_orders', 'manage_events', 'teacher', 'mentor']);
    }

    public function createVars(CreateVarsRequest $request, Workflow $workflow)
    {
        $validation = VarsValueObject::fromWorkflow($request->all());
        if ($validation->hasErrors()) {
            return $validation->errors();
        }

        return $workflow->addVar([
            'type' => $request->get('type'),
            'type_html_input' => $validation->getTypeForHtml(),
            'name' => $request->get('name'),
            'name_fa' => $request->get('name_fa'),
            'validation' => $validation->validatedValidation(),
            'description' => $request->get('description'),
        ])->save();
    }

    public function getVars(Request $request, Workflow $workflow)
    {
        return view('bpm::vars', compact('workflow'));
    }

}
