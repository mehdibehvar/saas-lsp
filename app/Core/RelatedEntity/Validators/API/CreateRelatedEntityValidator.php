<?php

namespace App\Core\RelatedEntity\Validators\API;

use App\Core\General\Contracts\EntityValidator;

class CreateRelatedEntityValidator extends EntityValidator
{
    public function rules(): array
    {
        return [
            'entity_type' => 'required|string',
            'entity_id' => 'required|numeric',
            'related_entity' => 'required|string',
            'related_entity_ids' => 'required|array',
        ];
    }

    public function hasCustomError(): bool
    {
        if (!modules($this->requestData['entity_type'])) {
            $this->setError('entity type وجود ندارد');

            return true;
        }

        return false;
    }
}
