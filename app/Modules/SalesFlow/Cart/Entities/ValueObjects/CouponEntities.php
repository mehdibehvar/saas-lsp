<?php

declare(strict_types = 1);

/*
 * This file is part of the LSP API and Panels projects
 *
 * Copyright (c) >= 2023 LSP
 *
 * file that was distributed with this source code.
 *
 * Feel free to edit as you please, and have fun.
 * Please follow OOP, SOLID and linux philosophy in development and becarefull about anti-patterns
 *
 * @CTO Mehrdad Dadkhah <dadkhah.ir@gmail.com>
 */

namespace App\Modules\SalesFlow\Cart\Entities\ValueObjects;

use App\Exceptions\LSPInvalidData;

class CouponEntities extends MustHaveEntities
{
    public static function fromArray(?array $data): self
    {
        if (null === $data) {
            return self::empty();
        }

        $result = [];
        foreach ($data as $entity) {
            $explodedEntity              = explode(',', $entity);
            list($entityType, $entityId) = $explodedEntity;
            if (!\in_array($entityType, self::validEntityTypes(), true)) {
                throw new LSPInvalidData('پارامتر ارسال شده معتبر نمی باشد.');
            }
            $result[] = [
                'id'          => $explodedEntity[2] ?? null,
                'entity_type' => $entityType,
                'entity_id'   => $entityId,
            ];
        }

        return new self($result);
    }
}
