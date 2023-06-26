<?php

namespace App\Core\BPMS\Shared\Validators\Tasks;

use Illuminate\Support\Carbon;
use BPM\Shared\Enums\EntranceChannelType;
use App\Core\General\Contracts\EntityValidator;

class NewTaskActionValidator extends EntityValidator
{
    public function rules(): array
    {
        return [
            'user_id' => 'required|numeric|exists:users,id',
            'product_id' => 'nullable', //TODO: must be required
            'refer_to' => 'required|numeric',
            'entrance_channel_type' => 'nullable|string',
            'private_plan' => 'nullable',
            'result' => 'required|string|min:10',
            'need_tracking' => 'nullable',
            'next_action_date' => 'required_without:need_tracking|datetime',
            'failure_reason' => 'required_without:need_tracking|string',
        ];
    }

    public function hasCustomError(): bool
    {
        $subtaskType = $this->requestData['entrance_channel_type'] ? EntranceChannelType::tryFrom($this->requestData['entrance_channel_type']) : '';
        if (!$subtaskType instanceof EntranceChannelType) {
            $this->setError('شروع تماس نامعتبر است');
            return true;
        }

        if ($this->requestData['need_tracking']) {
            if (Carbon::now()->gt(Carbon::parse($this->requestData['next_action_date']))) {
                $this->setError('تاریخ پیگیری بعدی در گذشته تنظیم شده است');
                return true;
            }
        }

        return false;
    }
}
