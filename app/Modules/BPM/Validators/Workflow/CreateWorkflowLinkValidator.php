<?php

namespace App\Modules\BPM\Validators\Workflow;

use App\Core\User\Facades\UserService;
use App\Core\General\Contracts\EntityValidator;
use App\Modules\BPM\Enums\Source;

class CreateWorkflowLinkValidator extends EntityValidator
{
    public function rules(): array
    {
        return [
            'creator' => 'nullable',
            'priority' => 'nullable',
            'full_name' => 'required',
            'mobile' => 'required|mobile',
            'email' => 'required|email',
            'description' => 'required|string',
            'time2call' => 'required',
            'owner_id' => 'required',
            'source' => 'required'
        ];
    }

    public function hasCustomError(): bool
    {
        if (!Source::tryFrom($this->requestData['source'])) {
            $this->setError('منبع ارسال فرم نامعتبر است');
            return true;
        }

        if ($this->requestData['owner_id'] && !in_array($this->requestData['owner_id'], UserService::getCrmUsers('ids'))) {
            $this->setError('مشاور انتخابی معتبر نیست');
            return true;
        }

        return false;
    }
}
