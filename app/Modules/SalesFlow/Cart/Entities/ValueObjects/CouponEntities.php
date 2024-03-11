<?php

namespace App\Modules\SalesFlow\Cart\Entities\ValueObjects;

use App\Exceptions\LSPInvalidData;

class CouponEntities extends MustHaveEntities
{
    public static function fromArray(?array $data): self
    {
        if (is_null($data)) {
            return self::empty();
        }

        $result = [];
        foreach ($data as $entity) {
            $explodedEntity = explode(',', $entity);
            [$entityType, $entityId] = $explodedEntity;
            if (!in_array($entityType, self::validEntityTypes())) {
                throw new LSPInvalidData('پارامتر ارسال شده معتبر نمی باشد.');
            }
            $result[] = [
                'id' => $explodedEntity[2] ?? null,
                'entity_type' => $entityType,
                'entity_id' => $entityId,
            ];
        }

        return new self($result);
    }
}
