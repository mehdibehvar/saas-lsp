<?php

namespace App\Services\SortOrder;

use App\DTOs\SortOrderDTO;
use App\Exceptions\SortOrderException;
use App\Services\SortOrder\Contracts\SortableRepository;
use Illuminate\Support\Facades\DB;
use Throwable;

class SortOrderService
{
    /**
     * SortOrderService constructor.
     *
     * @param SortOrderDTO $sortAdjustment
     */
    public function __construct(public SortOrderDTO $sortAdjustment){}

    /**
     * Entry point for order adjustment.
     *
     * @param SortOrderDTO $sortOrderDTO
     * @return bool
     * @throws Throwable
     */
    public static function adjustOrder(SortOrderDTO $sortOrderDTO): bool
    {
        return  (new static($sortOrderDTO))->executeOrderAdjustmentWithTransaction();
    }

    /**
     * Execute the order adjustment within a database transaction.
     *
     * @return bool
     * @throws Throwable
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
     *
     * @return bool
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
     *
     * @return string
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
     *
     * @return bool
     */
    private function needsReordering(): bool
    {
        return $this->sortAdjustment->getCurrentOrder() !== $this->sortAdjustment->getNewOrder();
    }
}
