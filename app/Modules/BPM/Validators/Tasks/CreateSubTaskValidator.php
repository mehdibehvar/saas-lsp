<?php

namespace Modules\BPM\Validators\Tasks;

use Core\Contracts\EntityValidator;
use Illuminate\Support\Carbon;
use Modules\BPM\Enums\WorkflowStateActionType;
use Modules\BPM\Enums\EntranceChannelType;
use Modules\BPM\Enums\TaskPriority;

class CreateSubTaskValidator extends EntityValidator
{
    public function rules(): array
    {
        return [
            'result' => 'required|min:10',
            'need_tracking' => 'nullable', //TODO: Must be a date
            'failure_reason' => 'required_without:need_tracking',
            'workflow_id' => 'required|exists:bpm_workflows,id',
            'private_plan' => 'required',
            'next_action_date' => 'nullable|date',
            'refer_to' => 'required|numeric',
            'priority' => 'required',
            'product_id' => 'required', //TODO: Add exists:products,id
            'entrance_channel_type' => 'required',
            'deadline' => 'nullable|date',
        ];
    }

    public function hasCustomError(): bool
    {
        if (!EntranceChannelType::tryFrom($this->requestData['entrance_channel_type'])) {
            $this->setError('کانال پیگیری معتبر نیست');

            return true;
        }

        if (!TaskPriority::tryFrom($this->requestData['priority'])) {
            $this->setError('اولویت معتبر نیست');

            return true;
        }

        if ($this->requestData['need_tracking']) {
            if (Carbon::now()->gt(Carbon::parse($this->requestData['next_action_date']))) {
                $this->setError('');

                return true;
            }
        }

        return false;
    }
}
