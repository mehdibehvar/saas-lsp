<?php

namespace App\Core\Bookmark\Validators;

use App\Core\General\Contracts\EntityValidator;
use Exception;

class BookmarkValidator extends EntityValidator
{
    public function rules(): array
    {
        return [
            'entity_type' => 'required|string',
            'entity_id' => 'required|numeric',
            'note' => 'nullable|string',
        ];
    }

    public function hasCustomError(): bool
    {
        $entityId = $this->get('entity_id');
        $entityType = base64_decode($this->get('entity_type'));

        if (!method_exists($entityType, 'query')) {
            $this->setError('موجودیت مورد نظر یافت نشد!');

            return true;
        }
        try {
            $entity = $entityType::query()->find($entityId);
        }catch (Exception $e) {
            $this->setError('موجودیت مورد نظر یافت نشد!');

            return true;
        }

        if (! $entity) {
            $this->setError('موجودیت مورد نظر یافت نشد!');

            return true;
        }

        return false;
    }
}
