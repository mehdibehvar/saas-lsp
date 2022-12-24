<?php

namespace Modules\BPM\Validators\Workflow;

use Modules\BPM\Enums\WorkflowStateActionType;
use Core\Contracts\EntityValidator;
use Modules\BPM\Enums\WorkflowStateEventSendTo;
use Modules\BPM\Enums\WorkflowStateEventType;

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
