<?php

namespace Modules\BPM\Validations\Tasks;

use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Validator;
use Modules\BPM\Enums\ActionType;
use Services\Validation\Validation;

class NewTaskActionValidation implements Validation
{
    private array $requestData = [];
    private array $errors = [];

    public static function fromRequest(array $data)
    {
        $newTaskActionValidation = new self();
        $newTaskActionValidation->requestData = $data;
        return $newTaskActionValidation;
    }

    public function hasErrors(): bool
    {
        $validation = Validator::make($this->requestData, [
            'actionType' => 'nullable|string',
            'product_ids' => 'required',
            'owner' => 'required|numeric',
            'fullname' => 'required|fullname',
            'mobile' => 'required|mobile',
            'email' => 'required|email',
            'result' => 'required|string|min:10',
            'need_tracking' => 'nullable|datetime',
            'next_action_date' => 'required_without:need_tracking|datetime',
            'failure_reason' => 'required|string',
        ]);

        if ($validation->fails()) {
            $this->errors += $validation->errors()->all();
            return true;
        }

        $actionType = $this->requestData['actionType'] ? ActionType::from($this->requestData['actionType']) : '';
        if (!$actionType instanceof ActionType) {
            $this->errors += ['شروع تماس نامعتبر است'];
            return true;
        }

        if ($this->requestData['need_tracking']) {
            if (Carbon::now()->gt(Carbon::parse($this->requestData['next_action_date']))) {
                $this->errors += ['تاریخ پیگیری بعدی در گذشته تنظیم شده است'];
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
