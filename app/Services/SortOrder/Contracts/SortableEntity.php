<?php

namespace App\Services\SortOrder\Contracts;

use Illuminate\Database\Eloquent\Builder;

/**
 *  📘 Usage documentation:
 *  See `docs/Infrastructure/sorting.md`
 *
 * @author Mohammadrasoul Asghari
 */
interface SortableEntity
{
    public function reorderItemsAfterRemoval(): int;

    public function shiftOrdersDown(int $newOrder): bool;

    public function shiftOrdersUp(int $newOrder): bool;

    public function baseSortQuery(): Builder;

    public function sortingColumnName(): string;

    public function determineNextSortOrderAtEnd(): int;
}

