<?php

namespace App\Core\Notification\Validators;

use App\Core\General\Contracts\EntityValidator;

class NotificationTemplateValidator extends EntityValidator
{
    public function rules(): array
    {
        return [
            'event' => 'required|exists:events,id',
            'user_id_column' => 'required|string|max:128',
            'title' => 'required|string|max:2048',
            'channels' => 'required|array',
            'content_sms' => 'nullable|string',
            'content_email' => 'nullable|string',
            'content_app' => 'nullable|string',
            'content_telegram' => 'nullable|string',
            'is_active' => 'nullable|in:on',
        ];
    }
}
