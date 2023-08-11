<?php

namespace App\Core\BPMS\Validators;

use App\Core\BPMS\Enums\FollowupChannel;
use App\Core\BPMS\Enums\SuccessProbability;
use App\Core\General\Contracts\EntityValidator;
use App\Core\Notification\Enums\NotificationChannels;

class FollowupSendMessageValidator extends EntityValidator
{
    public function rules(): array
    {
        return [
            'channels' => 'required|array',
            'channels.*' => 'string|in:'.implode(',', array_column(NotificationChannels::cases(), 'value')),
            'content_sms' => 'nullable|string',
            'content_mail' => 'nullable|string',
            'mail_title' => 'nullable|string',
            'content_app' => 'nullable|string',
            'content_telegram' => 'nullable|string',
        ];
    }
}
