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

namespace App\Core\Term\Http\Filters;

use App\Core\General\Contracts\EntityFilter;
use App\Core\Term\Entities\Term;
use App\Core\Term\Enums\TermModule;
use App\Core\Term\Enums\TermType;
use Illuminate\Database\Eloquent\Builder;

class TermFilter extends EntityFilter
{
    public function __construct()
    {
        $this->query = Term::query();
    }

    public function search(?string $searchKey = null): static
    {
        if (empty($searchKey) || null === $searchKey) {
            return $this;
        }

        $this->query->where(static function (Builder $query) use ($searchKey): void {
            $query->where('name_en', 'LIKE', "%{$searchKey}%")
                ->orWhere('name_fa', 'LIKE', "%{$searchKey}%")
                ->orWhere('slug', 'LIKE', "%{$searchKey}%")
                ->orWhere('content', 'LIKE', "%{$searchKey}%")
            ;
        });

        return $this;
    }

    public function byType(?string $type = null): static
    {
        if (null !== $type && null !== TermType::tryFrom($type)) {
            $this->query->where('type', $type);
        }

        return $this;
    }

    public function isParent(): static
    {
        $this->query->where('parent_id', '=', null);

        return $this;
    }

    public function byModule(?string $module = null): static
    {
        if (null !== $module && null !== TermModule::tryFrom($module)) {
            $this->query->where('module', $module);
        }

        return $this;
    }

    /**
     * Filter terms by their depth level.
     * Level 0 = root terms (no parent)
     * Level 1 = first level children.
     *
     * When selecting a parent term, we only want to show up to level 1,
     * because level 2 terms cannot have children (would exceed max depth of 3).
     */
    public function byMaxDepth(int $maxDepth = 1): static
    {
        $rootIds = Term::whereNull('parent_id')->pluck('id');

        if ($maxDepth < 1) {
            $this->query->whereIn('id', $rootIds);

            return $this;
        }

        $level1Ids = Term::whereIn('parent_id', $rootIds)->pluck('id');

        if ($maxDepth < 2) {
            $this->query->where(static function ($q) use ($rootIds, $level1Ids): void {
                $q->whereIn('id', $rootIds)
                    ->orWhereIn('id', $level1Ids)
                ;
            });

            return $this;
        }

        $level2Ids = Term::whereIn('parent_id', $level1Ids)->pluck('id');

        $this->query->where(static function ($q) use ($rootIds, $level1Ids, $level2Ids): void {
            $q->whereIn('id', $rootIds)
                ->orWhereIn('id', $level1Ids)
                ->orWhereIn('id', $level2Ids)
            ;
        });

        return $this;
    }

    /**
     * Exclude a term and all its descendants from the query.
     * This prevents circular references where a term becomes a child of itself or its descendants.
     */
    public function excludeTermAndDescendants(?int $termId): static
    {
        if (null === $termId) {
            return $this;
        }

        // Get all descendant IDs recursively
        $firstLevelIds  = Term::where('parent_id', $termId)->pluck('id')->toArray();
        $secondLevelIds = empty($firstLevelIds) ? [] :
            Term::whereIn('parent_id', $firstLevelIds)->pluck('id')->toArray();

        // Combine all IDs to exclude (term itself, children, and grandchildren)
        $excludeIds = array_merge([$termId], $firstLevelIds, $secondLevelIds);

        // Exclude all collected IDs
        if (!empty($excludeIds)) {
            $this->query->whereNotIn('id', $excludeIds);
        }

        return $this;
    }
}
