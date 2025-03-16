<?php

namespace App\Services\SortOrder\Contracts;

use Illuminate\Database\Eloquent\Builder;

interface SortableEntity
{
    public function reorderItemsAfterPosition(): int;

    public function shiftOrdersDown(int $newOrder): bool;

    public function shiftOrdersUp(int $newOrder): bool ;

    public function baseSortQuery(): Builder ;

    public function sortingColumnName(): string ;

    public static function findNextSortPositionFor(array $conditions = []): int;
}

