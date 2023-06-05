<?php

namespace App\Core\Notification\Validators;

use App\Core\General\Contracts\EntityValidator;

class NotificationMessageValidator extends EntityValidator
{
    public function rules(): array
    {
        // TODO: require content message if channels
        return [
            'event' => 'required|exists:core_events,id',
            'user_id_column' => 'required|string|max:128',
            'title' => 'required|string|max:2048',
            'channels' => 'required|array',
            'content_sms' => 'nullable|string',
            'content_mail' => 'nullable|string',
            'content_app' => 'nullable|string',
            'content_telegram' => 'nullable|string',
            'is_active' => 'nullable|in:on',
        ];
    }
}
