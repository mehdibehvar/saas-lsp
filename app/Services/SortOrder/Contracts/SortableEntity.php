<?php

namespace App\Services\SortOrder\Contracts;

interface SortableEntity
{
    public function reorderItemsAfterPosition(): int;

    public function shiftOrdersDown(int $newOrder): bool;

    public function shiftOrdersUp(int $newOrder): bool ;

    public static function findNextSortPositionFor(array $conditions = []): int;
}

