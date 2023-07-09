<?php

namespace App\Core\Bookmark\Validators;

use App\Core\General\Contracts\EntityValidator;
use App\Core\Platform\EntitiesMap\Entities\EntitiesMap;

class BookmarkValidator extends EntityValidator
{
    public function rules(): array
    {
        $entity_type = $this->get('entity_type');

        return [
            'entity_type' => 'required|string|in:'.implode(',', EntitiesMap::allTableName()),
            'entity_id' => "required|numeric|exists:$entity_type,id",
            'note' => 'nullable|string',
        ];
    }
}
