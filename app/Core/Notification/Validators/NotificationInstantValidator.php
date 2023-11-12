<?php

namespace App\Core\Notification\Validators;

use App\Core\General\Contracts\EntityValidator;
use App\Core\Notification\Enums\NotificationChannels;
use App\Core\Platform\EntitiesMap\Entities\EntitiesMap;
use Illuminate\Validation\Rule;

class NotificationInstantValidator extends EntityValidator
{
    public function rules(): array
    {

        return [
            'type' => ['required', Rule::in(['positions', 'roles', 'users'])],
            'position_id' => 'required_if:type,positions,exists:hr_positions,id',
            'role_id' => 'required_if:type,roles,exists:hr_roles,id',
            'user_id' => 'required_if:type,users,array',
            'user_id.*' => 'exists:users,id',
            'title' => 'required|string|max:2048',
            'channels' => 'required|array',
            'channels.*' => 'string|in:' . implode(',', array_column(NotificationChannels::cases(), 'value')),
            'content_sms' => 'nullable|string',
            'content_mail' => 'nullable|string',
            'content_app' => 'nullable|string',
            'content_telegram' => 'nullable|string',
        ];
    }
}
