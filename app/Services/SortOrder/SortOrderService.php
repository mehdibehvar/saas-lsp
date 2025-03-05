<?php

namespace App\Services\SortOrder;

use App\DTOs\SortOrderDTO;
use App\Exceptions\SortOrderException;
use Illuminate\Support\Facades\DB;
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
        $repository = $sortAdjustment->getRepository();

        if (!$sortAdjustment->needsAdjustment()) return true;

        try {
            DB::beginTransaction();

            $result = $this->executeRepositoryMethod(
                $sortAdjustment->getRepositoryMethodName(),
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

        return $repository->{$methodName}(
            currentOrder: $sortAdjustment->getCurrentOrder(),
            newOrder: $sortAdjustment->getNewOrder(),
            groupId: $sortAdjustment->getGroupId()
        );
    }
}
