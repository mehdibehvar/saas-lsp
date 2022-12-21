<?php

namespace Modules\BPM\Validators\Workflow;

use Modules\BPM\Enums\WorkflowStateActionType;
use Modules\BPM\Enums\EventType;
use Core\Contracts\EntityValidator;

class CreateActionValidator extends EntityValidator
{
    public function rules(): array
    {
        return [
            'event' => 'required',
            'action' => 'required',
            'template' => 'required|exists:notification_templates,id',
            'sendTo' => 'required',
        ];
    }

    public function hasCustomError(): bool
    {
        if (!EventType::tryFrom($this->requestData['event'])) {
            $this->setError('رویداد به درستی وارد نشده است');

            return true;
        }

        if (!WorkflowStateActionType::tryFrom($this->requestData['action'])) {
            $this->setError('اقدامک به درستی وارد نشده است');

            return true;
        }

        return false;
    }
}
