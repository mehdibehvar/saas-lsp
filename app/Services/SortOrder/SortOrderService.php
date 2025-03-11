<?php

namespace App\Services\SortOrder;

use App\DTOs\SortOrderDTO;
use App\Exceptions\SortOrderException;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Throwable;

class SortOrderService
{
    /**
     * Adjust the order of items in a collection.
     *
     * @param SortOrderDTO $sortAdjustment
     * @return bool
     * @throws Throwable
     */
    public function adjustOrder(SortOrderDTO $sortAdjustment): bool
    {
        if (!$sortAdjustment->needsAdjustment()) return true;

        try {
            DB::beginTransaction();

            $result = $this->executeRepositoryMethod(
                $this->getRepositoryMethodName(
                    isIncreasingOrder: $sortAdjustment->isIncreasingOrder()
                ),
                $sortAdjustment
            );

            if ($result) {
                DB::commit();
                return true;
            }

            DB::rollBack();
            return false;
        } catch (\Exception $e) {
            DB::rollBack();
            throw SortOrderException::sortOrderError();
        }
    }

    private function executeRepositoryMethod(
        string       $methodName,
        SortOrderDTO $sortAdjustment
    ): bool
    {
        $repository = $sortAdjustment->getRepository();
        $repository->setCurrentItem($sortAdjustment->item);

        return $repository->{$methodName}(
            currentOrder: $sortAdjustment->getCurrentOrder(),
            newOrder: $sortAdjustment->getNewOrder(),
            groupId: $this->getGroupId($sortAdjustment)
        );
    }

    private function getGroupId($sortAdjustment): mixed
    {
        if ($sortAdjustment->groupId !== null) {
            return $sortAdjustment->groupId;
        }

        if ($sortAdjustment->groupIdField !== null) {
            return $sortAdjustment->item->{$sortAdjustment->groupIdField};
        }

        return null;
    }

    private function getRepositoryMethodName($isIncreasingOrder): string
    {
        return $isIncreasingOrder
            ? 'decreaseOrderBetween'
            : 'increaseOrderBetween';
    }
}
