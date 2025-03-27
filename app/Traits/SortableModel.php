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

    public function findLastSortPosition(array $attributes = []): int
    {
        $instance = $this;

        if (!(isset($this) && $this->exists)) {
            $instance = new static;

            foreach ($attributes as $key => $value) {
                $instance->{$key} = $value;
            }
        }

        $query = $instance->baseSortQuery();
        $lastSortOrder = $query->max($instance->sortingColumnName());

        return $lastSortOrder ? $lastSortOrder + 1 : 1;
    }

    public function getCurrentOrder(): int
    {
        return $this->{$this->sortingColumnName()};
    }
}
