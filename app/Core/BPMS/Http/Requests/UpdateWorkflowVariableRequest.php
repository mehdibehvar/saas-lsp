<?php

namespace App\Core\BPMS\Http\Requests;

use App\Core\BPMS\Entities\Workflow;
use App\Core\BPMS\Entities\WorkflowVariable;
use App\Core\BPMS\Enums\WorkflowVariablesType;
use App\Core\Media\Enums\MimeTypeEnum;
use App\Http\Requests\BaseRequest;
use Illuminate\Validation\Rule;

class UpdateWorkflowVariableRequest extends BaseRequest
{
    public function rules(): array
    {
        /** @var Workflow $workflow */
        $workflow = request()->route('workflow');
        /** @var WorkflowVariable $variable */
        $variable = request()->route('variable');

        return [
            'name_fa' => 'required|string|max:512',
            'name_en' => [
                'required',
                'string',
                'max:256',
                Rule::unique((new WorkflowVariable())->getTable(), 'name_en')
                    ->where('workflow_id', $workflow->id)
                    ->ignore($variable->id)
            ],
            'type' => 'required|in:'.implode(',', array_column(WorkflowVariablesType::cases(), 'value')),
            'state_id' => 'nullable|in:'.implode(',', $workflow->states->pluck('id')->toArray()),
            'description' => 'nullable|string',
            'payload' => 'nullable|array',
            'payload.choices' => [
                'nullable',
                Rule::requiredIf(fn () => $this->get('type') === WorkflowVariablesType::Select->value),
            ],
            'payload.max_file_size' => [
                'nullable',
                Rule::requiredIf(fn () => $this->get('type') === WorkflowVariablesType::File->value),
            ],
            'payload.file_mime_types' => [
                'nullable',
                'array',
                Rule::requiredIf(fn () => $this->get('type') === WorkflowVariablesType::File->value),
            ],
            'payload.file_mime_types.*' => [
                'nullable',
                'in:' . implode(',', array_column(array_values(MimeTypeEnum::getExtension()), 'value')),
            ],
            'direction' => 'nullable|in:ltr,rtl',
            'display_in_client_form' => 'nullable|in:on',
            'is_key' => 'nullable|in:on',
            'is_required' => 'nullable|in:on',
        ];
    }

    public function attributes(): array
    {
        return [
            'payload.max_file_size' => 'حداکثر حجم فایل',
            'payload.file_mime_types' => 'فرمت های مجاز فایل',
        ];
    }

    public function messages(): array
    {
        return [
            'payload.choices.required' => 'موارد قابل انتخاب را مشخص کنید',
        ];
    }
}
