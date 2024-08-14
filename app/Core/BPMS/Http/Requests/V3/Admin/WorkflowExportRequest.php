<?php

namespace App\Core\BPMS\Http\Requests\V3\Admin;

use App\Core\BPMS\Enums\StatePosition;
use App\Http\Requests\BaseRequest;
use Illuminate\Validation\Rule;

class WorkflowExportRequest extends BaseRequest
{
    public function rules()
    {
        return [
            'workflow_id' => ['required', 'exists:bpms_workflows,id'],
            'state' => ['required', 'array'],
            'state.*' => ['required', Rule::enum(StatePosition::class)],
            'column' => ['required', 'array'],
            'column.*' => ['required', 'string', 'in:mobile,email,full_name,followup_count,last_followup_date'],
            'entities_type' => ['nullable', 'array'],
            'entities_type.*' => ['required', 'string', 'in:lms_products'],
            'entities_id' => ['nullable', 'array'],
            'entities_id.*' => ['required', 'string', 'exists:lms_products,id'],
            'followup_start_date' => ['nullable', 'date_format:Y-m-d'],
            'followup_end_date' => ['nullable', 'date_format:Y-m-d'],
        ];
    }

    protected function prepareForValidation()
    {
        $entities_type = [];
        $entities_id = [];
        foreach ($this->get('entity', []) as $entity) {
            list($entities_type[], $entities_id[]) = explode(',', $entity);
        }
        $this->merge(compact('entities_type', 'entities_id'));
    }

    public function attributes()
    {
        return [
            'workflow_id' => 'فرآیند',
            'state' => 'مرحله',
            'state.*' => 'مرحله',
            'column' => 'فیلدهای خروجی',
            'column.*' => 'فیلدهای خروجی',
            'entity' => 'فیلتر محصول',
            'entities_type' => 'فیلتر محصول',
            'entities_type.*' => 'فیلتر محصول',
            'entities_id' => 'فیلتر محصول',
            'entities_id.*' => 'فیلتر محصول',
            'followup_start_date' => 'ابندای بازه آخرین پیگری',
            'followup_end_date' => 'انتهای بازه آخرین پیگری',
        ];
    }
}
