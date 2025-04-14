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
use Illuminate\Support\Facades\DB;
use Throwable;

/**
 *  📘 Usage documentation:
 *  See `docs/Infrastructure/sorting.md`
 *
 * @author Mohammadrasoul Asghari
 */
class SortOrderService
{
    /**
     * SortOrderService constructor.
     */
    public function __construct(
        public SortOrderDTO $sortAdjustment,
    ) {}

    /**
     * Entry point for order adjustment.
     *
     * @throws Throwable
     */
    public static function adjustOrder(
        SortOrderDTO $sortOrderDTO,
    ): bool
    {
        return (new static(sortAdjustment: $sortOrderDTO))
            ->executeOrderAdjustmentWithTransaction();
    }

    /**
     * Execute the order adjustment within a database transaction.
     *
     * @throws Throwable
     * @throws SortOrderException
     */
    private function executeOrderAdjustmentWithTransaction(): bool
    {
        if (!$this->needsReordering()) {
            return true;
        }

        try {
            DB::beginTransaction();

            resolve(DuplicateSortOrderFixer::class)
                ->fix($this->sortAdjustment->item);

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
     * Process the order adjustment by calling the appropriate entity base class method.
     */
    private function processOrderAdjustment(): bool
    {
        $methodName = $this->determineClassMethod();

        return $this->sortAdjustment->item->{$methodName}(
            newOrder: $this->sortAdjustment->newOrder,
        );
    }

    /**
     * Determine which class method to call based on sort direction.
     */
    private function determineClassMethod(): string
    {
        $isIncreasingOrder =
            $this->sortAdjustment->item->getCurrentOrder() < $this->sortAdjustment->newOrder;

        return $isIncreasingOrder
            ? 'shiftOrdersDown'
            : 'shiftOrdersUp';
    }

    /**
     * Check if reordering is necessary.
     */
    private function needsReordering(): bool
    {
        return $this->sortAdjustment->item->sort_order !== $this->sortAdjustment->newOrder;
    }
}
