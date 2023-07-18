<?php

namespace App\Core\Announcement\Validators;

use App\Core\General\Contracts\EntityValidator;
use App\Core\Platform\EntitiesMap\Entities\EntitiesMap;

class AnnouncementValidator extends EntityValidator
{
    public function rules(): array
    {
        $entity_type = $this->get('entity_type');

        return [
            'entity_type' => 'nullable|string|in:'.implode(',', EntitiesMap::allTableName()),
            'entity_id' => "nullable|numeric|exists:$entity_type,id",
            'just_for_users' => 'nullable|array',
            'just_for_users.*' => 'numeric|exists:users,id',
            'just_for_positions' => 'nullable|array',
            'just_for_positions.*' => 'string|exists:hr_positions,name_en',
            'title' => 'required|string|max:256',
            'content' => 'required|string',
            'payload' => 'nullable|array',
            'starts_at' => 'nullable',
            'expires_at' => 'nullable',
        ];
    }
}
