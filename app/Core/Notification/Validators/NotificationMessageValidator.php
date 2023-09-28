<?php

namespace App\Core\Notification\Validators;

use App\Core\General\Contracts\EntityValidator;
use App\Core\Notification\Enums\NotificationChannels;
use App\Core\Platform\EntitiesMap\Entities\EntitiesMap;

class NotificationMessageValidator extends EntityValidator
{
    public function rules(): array
    {
        $entity_type = $this->get('entity_type');

        // TODO: require content message if channels
        return [
            'entity_type' => 'nullable|string|in:'.implode(',', EntitiesMap::allTableName()),
            'entity_id' => "nullable|numeric|exists:$entity_type,id",
            'event' => 'required|exists:core_events,id',
            'user_id_column' => 'required|string|max:128',
            'title' => 'required|string|max:2048',
            'channels' => 'required|array',
            'channels.*' => 'string|in:'.implode(',', array_column(NotificationChannels::cases(), 'value')),
            'content_sms' => 'nullable|string',
            'content_mail' => 'nullable|string',
            'content_app' => 'nullable|string',
            'content_telegram' => 'nullable|string',
            'is_active' => 'nullable|in:on',
        ];
    }
}
