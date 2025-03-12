<?php

namespace App\Services\SortOrder\Contracts;

use App\DTOs\SortOrderDTO;
use App\Exceptions\SortOrderException;
use App\Repositories\BaseRepository;
use Illuminate\Database\Eloquent\Builder;

abstract class SortableRepository extends BaseRepository
{
    protected ?SortOrderDTO $sortAdjustment = null;

    /**
     * Configure the repository with sort adjustment information.
     *
     * @param SortOrderDTO $sortAdjustment
     * @return self
     */
    public function withSortAdjustment(SortOrderDTO $sortAdjustment): self
    {
        $this->sortAdjustment = $sortAdjustment;
        return $this;
    }

    protected function scopeSortingQuery(): Builder
    {
      return $this->model->getModel()->query();
    }

    /**
     * Shift down the order of items between the specified orders in a group.
     * This decreases the sort_order value of items in the range.
     *
     * @param int $currentOrder The current order
     * @param int $newOrder The new order
     * @return bool
     * @throws SortOrderException
     */
    public function shiftOrdersDown(
        int $currentOrder,
        int $newOrder,
    ): bool {
        $this->ensureSortAdjustmentExists();
        $sortingColumn = $this->sortAdjustment->getSortingColumn();

        $result = $this->scopeSortingQuery()
            ->whereBetween(column: $sortingColumn, values: [$currentOrder + 1, $newOrder])
            ->decrement(column: $sortingColumn);

        if ($result) return true;

        return false;
    }

    /**
     * Shift up the order of items between the specified orders in a group.
     * This increases the sort_order value of items in the range.
     *
     * @param int $currentOrder The current order
     * @param int $newOrder The new order
     * @return bool
     * @throws SortOrderException
     */
    public function shiftOrdersUp(int $currentOrder, int $newOrder): bool
    {
        $this->ensureSortAdjustmentExists();
        $sortingColumn = $this->sortAdjustment->getSortingColumn();

        $result = $this->scopeSortingQuery()
            ->whereBetween(
                column: $sortingColumn,
                values: [$newOrder, $currentOrder - 1])
            ->increment(column: $sortingColumn);

        if ($result) return true;

        return false;
    }

    /**
     * @throws SortOrderException
     */
    protected function ensureSortAdjustmentExists(): void
    {
        if ($this->sortAdjustment === null) {
            throw SortOrderException::missingSortAdjustment();
        }
    }
}
