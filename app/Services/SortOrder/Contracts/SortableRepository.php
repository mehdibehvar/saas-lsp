<?php

declare(strict_types = 1);

/*
 * This file is part of the LSP API and Panels projects
 *
 * Copyright (c) >= 2023 LSP
 *
 * file that was distributed with this source code.
 *
 * Feel free to edit as you please, and have fun.
 * Please follow OOP, SOLID and linux philosophy in development and becarefull about anti-patterns
 *
 * @CTO Mehrdad Dadkhah <dadkhah.ir@gmail.com>
 */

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
     */
    public function withSortAdjustment(SortOrderDTO $sortAdjustment): self
    {
        $this->sortAdjustment = $sortAdjustment;

        return $this;
    }

    /**
     * Shift down the order of items between the specified orders in a group.
     * This decreases the sort_order value of items in the range.
     *
     * @param int $currentOrder The current order
     * @param int $newOrder     The new order
     *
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
            ->decrement(column: $sortingColumn)
        ;

        if ($result) {
            return true;
        }

        return false;
    }

    /**
     * Shift up the order of items between the specified orders in a group.
     * This increases the sort_order value of items in the range.
     *
     * @param int $currentOrder The current order
     * @param int $newOrder     The new order
     *
     * @throws SortOrderException
     */
    public function shiftOrdersUp(int $currentOrder, int $newOrder): bool
    {
        $this->ensureSortAdjustmentExists();
        $sortingColumn = $this->sortAdjustment->getSortingColumn();

        $result = $this->scopeSortingQuery()
            ->whereBetween(
                column: $sortingColumn,
                values: [$newOrder, $currentOrder - 1]
            )
            ->increment(column: $sortingColumn)
        ;

        if ($result) {
            return true;
        }

        return false;
    }

    protected function scopeSortingQuery(): Builder
    {
        return $this->model->getModel()->query();
    }

    /**
     * @throws SortOrderException
     */
    protected function ensureSortAdjustmentExists(): void
    {
        if (null === $this->sortAdjustment) {
            throw SortOrderException::missingSortAdjustment();
        }
    }
}
