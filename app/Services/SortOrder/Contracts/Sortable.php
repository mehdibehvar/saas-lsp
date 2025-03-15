<?php

namespace App\Services\SortOrder\Contracts;

interface Sortable
{
    public function reorderItemsAfterPosition(): int;

    public function shiftOrdersDown(int $newOrder): bool;

    public function shiftOrdersUp(int $newOrder): bool ;
}

