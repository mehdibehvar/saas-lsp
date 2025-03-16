<?php

namespace App\Traits;

use Cassandra\Cluster\Builder;

trait SortableModel
{
    protected function sortingColumnName(): string
    {
        return 'sort';
    }

    protected function baseSortQuery(): Builder
    {
        return $this->newQuery();
    }

    public function reorderItemsAfterPosition(): int
    {
        return $this->baseSortQuery()
            ->where(
                column: $this->sortingColumnName(),
                operator: '>',
                value: $this->getCurrentOrder()
            )
            ->decrement(column: $this->sortingColumnName());
    }

    public function shiftOrdersUp(int $newOrder): bool
    {
        $sortingColumn = $this->sortingColumnName();

        return $this->baseSortQuery()
            ->whereBetween(
                column: $sortingColumn,
                values: [$newOrder, $this->getCurrentOrder() - 1]
            )
            ->increment(column: $sortingColumn);
    }

    public function shiftOrdersDown(int $newOrder): bool
    {
        $sortingColumn = $this->sortingColumnName();

        return $this->baseSortQuery()
            ->whereBetween(
                column: $sortingColumn,
                values: [
                    $this->getCurrentOrder() + 1,
                    $newOrder
                ])
            ->decrement(column: $sortingColumn);
    }

    public function getNextSortOrder(): int
    {
        $lastSortOrder = $this->baseSortQuery()->max($this->sortingColumnName());

        return $lastSortOrder ? $lastSortOrder + 1 : 1;
    }

    public function getCurrentOrder(): int
    {
        return $this->{$this->sortingColumnName()};
    }
}
