<?php

namespace App\Core\BPMS\Http\Controllers;

use App\Core\BPMS\Entities\Workflow;
use App\Core\BPMS\Entities\WorkflowVariable;
use App\Core\BPMS\Enums\WorkflowVariablesType;
use App\Core\BPMS\Validators\WorkflowVariableValidator;
use App\Core\General\Services\KeyValueStandard\KeyValueHelper;
use App\Core\General\Services\ResponseFactory\JsonResponse;
use Illuminate\Http\Request;

class WorkflowVariableController
{
    public function createOrUpdate(Request $request, Workflow $workflow, WorkflowVariable $variable)
    {
        $validator = WorkflowVariableValidator::validateOrFail($request->all());
        $data = $validator->only([
            'name_fa', 'name_en', 'type', 'direction',
            'description', 'payload', 'display_in_client_form',
            'is_key', 'state_id', 'is_required',
        ]);

        $choices = null;
        if (isset($data['payload']['choices'])) {
            $choices = KeyValueHelper::deserialize($data['payload']['choices']);
            $choices = array_filter($choices);
        }
        $direction = $data['direction'] ?? 'rtl';
        $validation = isset($data['is_required']) ? 'required|' : 'nullable|';
        $variableType = WorkflowVariablesType::from($data['type']);
        if ($variableType->isSelect()) {
            $validation .= 'in:' . implode(',', array_keys($choices));
        } else {
            $validation .= $variableType->getValidationRules();
        }

        $variable->workflow_id = $workflow->id;
        $variable->state_id = $data['state_id'];
        $variable->type = $data['type'];
        $variable->name_fa = $data['name_fa'];
        $variable->name_en = $data['name_en'];
        $variable->validation = $validation;
        $variable->description = $data['description'] ?? null;
        $variable->payload = compact('choices', 'direction');
        $variable->display_in_client_form = isset($data['display_in_client_form']);
        $variable->is_key = isset($data['is_key']);
        $variable->save();

        return JsonResponse::success(
            'متغیر فرایند با موفقیت ذخیره شد.',
            ['backUrl' => route('bpms.workflow.edit', ['workflow' => $workflow->id, 'tab' => 'variables'])]
        );
    }

    public function delete(Workflow $workflow, WorkflowVariable $variable)
    {
        $variable->delete();

        return JsonResponse::success(
            'متغیر فرایند با موفقیت حذف شد.',
            ['backUrl' => route('bpms.workflow.edit', ['workflow' => $workflow->id, 'tab' => 'variables'])]
        );
    }
}
