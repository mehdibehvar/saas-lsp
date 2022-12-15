<?php

namespace Modules\BPM\Validators\Tasks;

use Core\Contracts\EntityValidator;
use Illuminate\Support\Carbon;
use Modules\BPM\Enums\ActionType;
use Modules\BPM\Enums\TaskPriority;

class CreateSubTaskValidator extends EntityValidator
{
    public function rules(): array
    {
        return [
            'result' => 'required|min:10',
            'need_tracking' => 'nullable|datetime',
            'failure_reason' => 'required_without:need_tracking',
            'workflow_id' => 'required|exists:bpm_workflows,id',
            'private_plan' => 'required',
            'next_action_date' => 'required|datetime',
            'refer_to' => 'required|numeric',
            'priority' => 'required',
            'product_id' => 'required|exists:products,id',
            'actionType' => 'required',
        ];
    }

    public function hasCustomError(): bool
    {
        if (!ActionType::tryFrom($this->requestData['actionType']) instanceof ActionType) {
            $this->setError('');

            return true;
        }

        if (!TaskPriority::tryFrom($this->requestData['priority']) instanceof TaskPriority) {
            $this->setError('');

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
