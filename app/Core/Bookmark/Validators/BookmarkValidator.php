<?php

namespace App\Core\Bookmark\Validators;

use App\Core\General\Contracts\EntityValidator;

class BookmarkValidator extends EntityValidator
{
    public function rules(): array
    {
        $entity_type = $this->get('entity_type');

        return [
            'entity_type' => 'required|string|tableName',
            'entity_id' => "required|numeric|exists:$entity_type,id",
            'note' => 'nullable|string',
        ];
    }
}
