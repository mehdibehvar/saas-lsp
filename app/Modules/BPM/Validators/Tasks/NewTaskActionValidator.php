<?php

namespace Modules\BPM\Validators\Tasks;

use Illuminate\Support\Carbon;
use Modules\BPM\Enums\EntranceChannelType;
use Core\Contracts\EntityValidator;

class NewTaskActionValidator extends EntityValidator
{
    public function rules(): array
    {
        return [
            'product_id' => 'required',
            'owner_id' => 'required|numeric',
            'workflow_id' => 'required|numeric',
            'entrance_channel_type' => 'nullable|string',
            'full_name' => 'required|fullName',
            'mobile' => 'required|mobile',
            'email' => 'required|email',
            'result' => 'required|string|min:10',
            'need_tracking' => 'nullable|date',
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
