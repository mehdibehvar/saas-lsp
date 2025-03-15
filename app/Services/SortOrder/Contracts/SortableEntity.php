<?php

namespace App\Services\SortOrder\Contracts;

use App\Models\BaseModel;
use Illuminate\Database\Eloquent\Builder;

abstract class SortableEntity extends BaseModel implements Sortable
{
   protected string $sorting_column = 'sort';

   protected function baseSortQuery(): Builder
   {
       return $this->newQuery();
   }

    public function reorderItemsAfterPosition(): int
    {
        return $this->baseSortQuery()
            ->where(
                column: $this->sorting_column,
                operator: '>',
                value: $this->getCurrentOrder()
            )
            ->decrement(column: $this->sorting_column);
    }

    public function shiftOrdersUp(int $newOrder): bool
    {
        $sortingColumn = $this->sorting_column;

        $result = $this->baseSortQuery()
            ->whereBetween(
                column: $sortingColumn,
                values: [$newOrder, $this->getCurrentOrder() - 1]
            )
            ->increment(column: $sortingColumn);

        if ($result) return true;

        return false;
    }

    public function shiftOrdersDown(int $newOrder): bool
    {
        $sortingColumn = $this->sorting_column;

        $result = $this->baseSortQuery()
            ->whereBetween(column: $sortingColumn, values: [$this->getCurrentOrder() + 1, $newOrder])
            ->decrement(column: $sortingColumn);

        if ($result) return true;

        return false;
    }

    public function getNextSortOrder(): int
    {
        $lastSortOrder = $this->baseSortQuery()->max($this->sorting_column);

        return $lastSortOrder ? $lastSortOrder + 1 : 1;
    }

    public function getCurrentOrder():int
    {
      return $this->{$this->sorting_column};
    }
}
