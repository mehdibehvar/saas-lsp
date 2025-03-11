<?php

namespace App\Services\SortOrder\Contracts;

use App\Models\BaseModel;
use App\Repositories\BaseRepository;
use Illuminate\Database\Eloquent\Builder;

abstract class SortableRepository extends BaseRepository
{
    protected BaseModel $currentItem;

    public function setCurrentItem(BaseModel $item): self
    {
        $this->currentItem = $item;
        return $this;
    }
    protected function buildSortingQuery(): Builder
    {
      return $this->model->getModel()->query();
    }
    /**
     * Decrease the order of items between the specified orders in a group.
     *
     * @param int $currentOrder The current order
     * @param int $newOrder The new order
     * @param int $groupId The group ID
     * @return bool
     */
    public function decreaseOrderBetween(
        int $currentOrder,
        int $newOrder,
        int $groupId,
    ): bool {
        $result = $this->buildSortingQuery()
            ->whereBetween(column: 'sort_order', values: [$currentOrder + 1, $newOrder])
            ->decrement(column: 'sort_order');

        if ($result) return true;

        return false;
    }

    /**
     * Increase the order of items between the specified orders in a group.
     *
     * @param int $currentOrder The current order
     * @param int $newOrder The new order
     * @param mixed $groupId The group ID
     * @return bool
     */
    public function increaseOrderBetween(int $currentOrder, int $newOrder, mixed $groupId): bool
    {
        $result = $this->buildSortingQuery()
            ->whereBetween(column: 'sort_order', values: [$newOrder, $currentOrder - 1])
            ->increment(column: 'sort_order');

        if ($result) return true;

        return false;
    }

    /**
     * Decrement orders above a specific position
     *
     * @param mixed $groupId The group ID
     * @param int $sortOrder The sort order
     * @return bool
     */
    public function decrementOrderAbove(mixed $groupId, int $sortOrder): bool
    {
        $result = $this->model->getModel()
            ->where(column: 'banner_position_id', operator: $groupId)
            ->where(column: 'sort_order', operator: '>', value: $sortOrder)
            ->decrement(column: 'sort_order');

        if ($result) return true;

        return false;
    }
}
