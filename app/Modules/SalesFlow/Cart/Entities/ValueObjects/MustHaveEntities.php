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
use App\Modules\HLMS\Entities\Course as HLMSCourse;
use App\Modules\LMS\Product\Entities\Product as LmsProduct;
use App\Modules\Shop\Entities\Product as ShopProduct;
use App\Modules\Survey\Entities\SurveyItem;

class MustHaveEntities
{
    public function __construct(
        private array $entities
    ) {
    }

    // Construct name
    public static function fromArray(?array $data): self
    {
        if (null === $data) {
            return self::empty();
        }

        $result = [];
        foreach ($data as $entity) {
            list($entityType, $entityId) = explode(',', $entity);
            if (!\in_array($entityType, self::validEntityTypes(), true)) {
                throw new LSPInvalidData('پارامتر ارسال شده معتبر نمی باشد.');
            }
            $result[$entityType][] = $entityId;
        }

        return new self($result);
    }

    // Construct name
    public static function empty(): self
    {
        return new self([]);
    }

    public function isEmpty(): bool
    {
        $entities = $this->entities();
        if (empty($entities)) {
            return true;
        }

        $nonEmptyEntities = array_filter($entities, static function ($ids) {
            return \is_array($ids) && !empty($ids);
        });

        return empty($nonEmptyEntities);
    }

    public function entities(): array
    {
        return $this->entities ?? [];
    }

    protected static function validEntityTypes(): array
    {
        return [
            (new LmsProduct())->getMorphClass(),
            (new HLMSCourse())->getMorphClass(),
            (new SurveyItem())->getMorphClass(),
            (new ShopProduct())->getMorphClass(),
        ];
    }
}
