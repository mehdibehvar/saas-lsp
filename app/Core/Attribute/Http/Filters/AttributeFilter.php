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

namespace App\Core\Attribute\Http\Filters;

use App\Core\Attribute\Entities\Attribute;
use App\Core\General\Contracts\EntityFilter;
use Illuminate\Database\Eloquent\Builder;

class AttributeFilter extends EntityFilter
{
    public function __construct()
    {
        $this->query = Attribute::query();
    }

    public function search(string $searchKey = null): static
    {
        $this->query->where(static function (Builder $query) use ($searchKey): void {
            $query->where('name_fa', 'LIKE', "%{$searchKey}%")
                ->orWhere('name_en', 'LIKE', "%{$searchKey}%")
            ;
        });

        return $this;
    }

    public function byEntity(?string $entityType = null, ?int $entityId = null): static
    {
        $this->query->when($entityType, function ($query) use ($entityType): void {
            $this->query->where('entity', $entityType);
        });

        $this->query->when($entityId, function ($query) use ($entityId): void {
            $this->query->where('entity_id', $entityId);
        });

        return $this;
    }

    public function byCategoryId(?int $categoryId): static
    {
        if (!empty($categoryId)) {
            $this->query->whereHas('categories', static function ($q) use ($categoryId) {
                return $q->where('term_id', $categoryId);
            });
        }

        return $this;
    }

    public function byTemplate(?string $template): static
    {
        if (!empty($template)) {
            $this->query->where('template', $template);
        }

        return $this;
    }

    public function isVerified(): static
    {
        $this->query->where('is_verified', true);

        return $this;
    }
}
