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
use Illuminate\Support\Collection;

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
        // Start with root terms
        $terms = collect([Term::whereNull('parent_id')->pluck('id')]);

        // Add children up to max depth
        for ($i = 0; $i < $maxDepth; ++$i) {
            $terms->push(
                Term::whereIn('parent_id', $terms[$i])->pluck('id')
            );
        }

        // Combine all levels and filter
        $this->query->whereIn('id', $terms->flatten());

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

        // Get the term with all its descendants using the childrenNodes relationship
        $term = Term::with('childrenNodes')->find($termId);

        if (!$term) {
            return $this;
        }

        // Collect all descendant IDs recursively
        $excludeIds = collect([$termId]);
        $this->collectDescendantIds($term, $excludeIds);

        // Exclude all collected IDs
        $this->query->whereNotIn('id', $excludeIds);

        return $this;
    }

    /**
     * Helper method to collect all descendant IDs recursively.
     */
    private function collectDescendantIds(Term $term, Collection &$ids): void
    {
        foreach ($term->childrenNodes as $child) {
            $ids->push($child->id);
            $this->collectDescendantIds($child, $ids);
        }
    }
}
