<?php

namespace Modules\BPM\Validations;

use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Validator;
use Modules\BPM\Enums\ActionType;
use Modules\BPM\Enums\TaskPriority;
use Services\Validation\Validation;

class ActionsValidation implements Validation
{
    private array $requestData = [];
    private array $errors = [];

    public static function fromRequest(array $requestData): self
    {
        $actionsValidation = new self();
        $actionsValidation->requestData = $requestData;

        return $actionsValidation;
    }

    public function hasErrors(): bool
    {
        $validation = Validator::make($this->requestData, [
            'result' => 'required|min:10',
            'need_tracking' => 'nullable|datetime',
            'failure_reason' => 'required_without:need_tracking',
            'workflow' => 'required|exists:bpm_workflows,id',
            'private_plan' => 'required',
            'next_action_date' => 'required|datetime',
            'refer_to' => 'required|numeric',
            'priority' => 'required',
            'product_id' => 'required|exists:products,id',
            'actionType' => 'required',
        ]);

        if ($validation->fails()) {
            $this->errors += $validation->errors()->all();
            return $validation->fails();
        }

        if (!ActionType::tryFrom($this->requestData['actionType']) instanceof ActionType) {
            $this->errors += [];
            return true;
        }

        if (!TaskPriority::tryFrom($this->requestData['priority']) instanceof TaskPriority) {
            $this->errors += [];
            return true;
        }

        if ($this->requestData['need_tracking']) {
            if (Carbon::now()->gt(Carbon::parse($this->requestData['next_action_date']))) {
                $this->errors += [];
                return true;
            }
        }

        return false;
    }

    public function errors(): array
    {
        return $this->errors;
    }

    public function get(string $key): mixed
    {
        return $this->requestData[$key] ?? null;
    }

    public function all(): array
    {
        return $this->requestData;
    }
}
