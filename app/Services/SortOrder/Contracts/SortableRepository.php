<?php

namespace App\Services\SortOrder\Contracts;

interface SortableRepository
{
    /**
     * Decrease the order of items between the specified orders in a group.
     *
     * @param int $currentOrder The current order
     * @param int $newOrder The new order
     * @param mixed $groupId The group ID
     * @return bool
     */
    public function decreaseOrderBetween(int $currentOrder, int $newOrder, mixed $groupId): bool;

    /**
     * Increase the order of items between the specified orders in a group.
     *
     * @param int $currentOrder The current order
     * @param int $newOrder The new order
     * @param mixed $groupId The group ID
     * @return bool
     */
    public function increaseOrderBetween(int $currentOrder, int $newOrder, mixed $groupId): bool;
}
