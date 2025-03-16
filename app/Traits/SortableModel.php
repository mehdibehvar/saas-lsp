<?php

namespace App\Traits;


use Illuminate\Database\Eloquent\Builder;

trait SortableModel
{
    public function sortingColumnName(): string
    {
        return 'sort';
    }

    public function baseSortQuery(): Builder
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

    public static function findNextSortPositionFor(array $conditions = []): int
    {
        $instance = new static;
        $query = $instance->newQuery();

        foreach ($conditions as $column => $value) {
            $query->where($column, $value);
        }

        $lastSortOrder = $query->max($instance->sortingColumnName());

        return $lastSortOrder ? $lastSortOrder + 1 : 1;
    }

    public function getCurrentOrder(): int
    {
        return $this->{$this->sortingColumnName()};
    }
}
