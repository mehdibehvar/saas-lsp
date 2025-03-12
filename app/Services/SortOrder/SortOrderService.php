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

namespace App\Services\SortOrder;

use App\DTOs\SortOrderDTO;
use App\Exceptions\SortOrderException;
use App\Services\SortOrder\Contracts\SortableRepository;
use Illuminate\Support\Facades\DB;

class SortOrderService
{
    /**
     * SortOrderService constructor.
     */
    public function __construct(
        public SortOrderDTO $sortAdjustment
    ) {
    }

    /**
     * Entry point for order adjustment.
     *
     * @throws \Throwable
     */
    public static function adjustOrder(SortOrderDTO $sortOrderDTO): bool
    {
        return (new static($sortOrderDTO))->executeOrderAdjustmentWithTransaction();
    }

    /**
     * Execute the order adjustment within a database transaction.
     *
     * @throws \Throwable
     */
    private function executeOrderAdjustmentWithTransaction(): bool
    {
        if (!$this->needsReordering()) {
            return true;
        }

        try {
            DB::beginTransaction();

            $result = $this->processOrderAdjustment();

            if ($result) {
                DB::commit();

                return true;
            }

            DB::rollBack();

            return false;
        } catch (\Exception $e) {
            DB::rollBack();

            throw SortOrderException::sortOrderError($e->getMessage());
        }
    }

    /**
     * Process the order adjustment by calling the appropriate repository method.
     */
    private function processOrderAdjustment(): bool
    {
        $repository = $this->prepareRepository();
        $methodName = $this->determineRepositoryMethod();

        return $repository->{$methodName}(
            currentOrder: $this->sortAdjustment->getCurrentOrder(),
            newOrder: $this->sortAdjustment->getNewOrder(),
        );
    }

    private function prepareRepository(): SortableRepository
    {
        $repository = $this->sortAdjustment->getRepository();
        $repository->withSortAdjustment($this->sortAdjustment);

        return $repository;
    }

    /**
     * Determine which repository method to call based on sort direction.
     */
    private function determineRepositoryMethod(): string
    {
        $isIncreasingOrder =
            $this->sortAdjustment->getCurrentOrder() < $this->sortAdjustment->getNewOrder();

        return $isIncreasingOrder
            ? 'shiftOrdersDown'
            : 'shiftOrdersUp';
    }

    /**
     * Check if reordering is necessary.
     */
    private function needsReordering(): bool
    {
        return $this->sortAdjustment->getCurrentOrder() !== $this->sortAdjustment->getNewOrder();
    }
}
