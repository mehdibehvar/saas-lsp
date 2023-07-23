<?php

namespace App\Core\BPMS\Http\Controllers;

use App\Core\BPMS\Entities\Workflow;
use App\Core\BPMS\Enums\WorkflowType;
use App\Core\BPMS\Http\Filters\WorkflowFilter;
use App\Core\BPMS\Validators\WorkflowValidator;
use App\Core\General\Services\ResponseFactory\JsonResponse;
use App\Core\General\Services\ResponseFactory\WebResponse;
use App\Core\User\Facades\UserService;
use Illuminate\Http\Request;

class WorkflowController
{
    public function list(Request $request)
    {
        $workflows = (new WorkflowFilter())
            ->with(['states', 'variables'])
            ->search($request->get('s'))
            ->paginate(config('pagination.default_per_page'));

        return WebResponse::view(
            'modules.bpms.workflow.list',
            compact('workflows')
        );
    }

    public function add()
    {
        $workflowTypes = WorkflowType::cases();

        return WebResponse::view(
            'modules.bpms.workflow.form',
            compact('workflowTypes')
        );
    }

    public function edit(Workflow $workflow)
    {
        $workflowTypes = WorkflowType::cases();

        return WebResponse::view(
            'modules.bpms.workflow.form',
            compact('workflowTypes', 'workflow')
        );
    }

    public function createOrUpdate(Request $request, Workflow $workflow)
    {
        $validator = WorkflowValidator::validateOrFail($request->all());
        $data = $validator->only([
            'type', 'allowed_initiators', 'workflow_manager',
            'name_fa', 'name_en', 'max_duration',
        ]);

        $workflow->created_by = UserService::userId();
        $workflow->type = $data['type'];
        $workflow->name_fa = $data['name_fa'];
        $workflow->name_en = $data['name_en'];
        $workflow->max_duration = $data['max_duration'];
        $workflow->workflow_manager = $data['workflow_manager'];
        $workflow->allowed_initiators = $data['allowed_initiators'];
        $workflow->save();

        return JsonResponse::success('فرایند با موفقیت ذخیره شد.',
            ['backUrl' => route('bpms.workflow.edit', $workflow->getKey())]
        );
    }

    public function delete(Workflow $workflow)
    {
        $workflow->delete();

        return JsonResponse::success('فرایند با موفقیت حذف شد.');
    }
}
