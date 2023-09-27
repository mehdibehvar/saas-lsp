<?php

namespace App\Core\Attachment\Validators;

use App\Core\General\Contracts\EntityValidator;
use App\Core\Platform\EntitiesMap\Entities\EntitiesMap;

class AttachmentValidator extends EntityValidator
{
    public function rules(): array
    {
        $entity_type = $this->get('entity_type');

        return [
            'entity_type' => 'nullable|string|in:'.implode(',', EntitiesMap::allTableName()),
            'entity_id' => "nullable|numeric|exists:$entity_type,id",
            'title' => 'required|max:250',
            'file' => request()->routeIs('core.file.manager.update') ? 'nullable' : 'required',
        ];
    }

    public function hasCustomError(): bool
    {
        // TODO: validate file data.
//        $fileData = json_decode($this->get('file'), true);
        return false;
    }
}
