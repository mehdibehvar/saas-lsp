<?php

namespace App\Core\BPMS\Http\Controllers;

use App\Core\BPMS\Entities\Workflow;
use App\Core\BPMS\Entities\WorkflowState;
use App\Core\BPMS\Validators\WorkflowStateValidator;
use App\Core\General\Services\ResponseFactory\JsonResponse;
use Illuminate\Http\Request;

class WorkflowStateController
{
    public function createOrUpdate(Request $request, Workflow $workflow, WorkflowState $state)
    {
        $validator = WorkflowStateValidator::validateOrFail($request->all());
        $data = $validator->only([
            'name_fa', 'name_en', 'position',
            'color', 'docs', 'max_duration',
            'allowed_owners',
        ]);

        $state->workflow_id = $workflow->id;
        $state->name_fa = $data['name_fa'];
        $state->name_en = $data['name_en'];
        $state->position = $data['position'];
        $state->payload = ['color' => $data['color']];
        $state->docs = $data['docs'];
        $state->max_duration = $data['max_duration'] * 60;
        $state->allowed_owners = $data['allowed_owners'];
        $state->is_active = isset($data['is_active']);
        $state->order = $state->nextOrder();
        $state->save();

        return JsonResponse::success('ذخیره شد.',
            ['backUrl' => route('bpms.workflow.edit', ['workflow' => $workflow->id, 'tab' => 'states'])]
        );
    }

    public function delete(Workflow $workflow, WorkflowState $state)
    {
        $state->delete();

        return JsonResponse::success('حذف شد.',
            ['backUrl' => route('bpms.workflow.edit', ['workflow' => $workflow->id, 'tab' => 'states'])]
        );
    }

    public function toggle(Workflow $workflow, WorkflowState $state)
    {
        $state->is_active = !$state->is_active;
        $state->save();

        return JsonResponse::success('ذخیره شد.',
            ['backUrl' => route('bpms.workflow.edit', ['workflow' => $workflow->id, 'tab' => 'states'])]
        );
    }
}
