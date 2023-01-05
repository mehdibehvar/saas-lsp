<?php

namespace Modules\BPM\Validators\Workflow;

use Core\Contracts\EntityValidator;
use Modules\BPM\Enums\ReportType;

class CreateReportValidator extends EntityValidator
{
    public function rules(): array
    {
        return [
            'type' => 'required|string',
            'label' => 'required',
            'entity' => 'required',
            'field' => 'required',
            'function' => 'required',
            'value_grouping' => 'required',
            'group_by' => 'required',
        ];
    }

    public function hasCustomError(): bool
    {
        if (!ReportType::tryFrom($this->requestData['type'])) {
            $this->setError('نوع گزارش نامعتبر است');

            return true;
        }

        return false;
    }
}
