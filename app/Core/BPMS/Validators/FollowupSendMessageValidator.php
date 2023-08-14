<?php

namespace App\Core\BPMS\Validators;

use App\Core\BPMS\Enums\FollowupChannel;
use App\Core\General\Contracts\EntityValidator;

class FollowupSendMessageValidator extends EntityValidator
{
    public function rules(): array
    {
        return [
            'channel' => 'required|string|in:'. implode(',', array_column(FollowupChannel::cases(), 'value')),
            'content_sms' => 'nullable|string',
            'content_mail' => 'nullable|string',
            'mail_title' => 'nullable|string',
            'content_app' => 'nullable|string',
            'content_telegram' => 'nullable|string',
        ];
    }
}
