<?php

namespace App\Core\BPMS\Shared\Validators\Workflow;

use App\Core\BPMS\Shared\Enums\WorkflowStateActionType;
use App\Core\General\Contracts\EntityValidator;
use App\Core\BPMS\Shared\Enums\WorkflowStateEventSendTo;
use App\Core\BPMS\Shared\Enums\WorkflowStateEventType;

class CreateActionValidator extends EntityValidator
{
    public function rules(): array
    {
        return [
            'event' => 'required',
            'action' => 'required',
            'template' => 'required|exists:notification_templates,id',
            'send-to' => 'required',
        ];
    }

    public function hasCustomError(): bool
    {
        if (!WorkflowStateEventType::tryFrom($this->requestData['event'])) {
            $this->setError('رویداد به درستی وارد نشده است');

            return true;
        }

        if (!WorkflowStateEventSendTo::tryFrom($this->requestData['send-to'])) {
            $this->setError('ارسال به درستی وارد نشده است');

            return true;
        }

        if (!WorkflowStateActionType::tryFrom($this->requestData['action'])) {
            $this->setError('اقدامک به درستی وارد نشده است');

            return true;
        }

        return false;
    }
}
