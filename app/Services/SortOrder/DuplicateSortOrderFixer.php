<?php

namespace App\Services\SortOrder;

use App\Exceptions\SortOrderException;
use App\Services\SortOrder\Contracts\SortableEntity;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Throwable;

class DuplicateSortOrderFixer
{
    /**
     * Fix duplicate sort orders for a sortable entity.
     *
     * @param SortableEntity $entity
     * @return void
     * @throws SortOrderException
     */
    public function fix(SortableEntity $entity): void
    {
        $sortColumn = $entity->sortingColumnName();
        $query = $entity->baseSortQuery();

        try {
            DB::transaction(function () use ($entity, $sortColumn, $query) {
                // 1. Find duplicates
                $duplicates = $this->findDuplicateSortOrders($query, $sortColumn);

                if (empty($duplicates)) {
                    return;
                }

                // 2. Resolve duplicates
                $this->resolveDuplicates($entity, $sortColumn, $duplicates);
            });
        } catch (Throwable $e) {
            if ($e instanceof SortOrderException) throw $e;

            throw SortOrderException::sortOrderError($e->getMessage());
        }
    }

    /**
     * Find all duplicate sort orders.
     *
     * @param Builder $query
     * @param string $sortColumn
     * @return array
     * @throws SortOrderException
     */
    private function findDuplicateSortOrders(Builder $query, string $sortColumn): array
    {
        try {
            $records = $query->select($sortColumn)->get();

            return $records
                ->groupBy($sortColumn)
                ->map->count()
                ->filter(fn ($count) => $count > 1)
                ->toArray();

        } catch (Throwable $e) {
            throw SortOrderException::duplicateDetectionFailed($e->getMessage());
        }
    }

    /**
     * Resolve duplicate sort orders by incrementing subsequent items.
     *
     * @param SortableEntity $entity
     * @param string $sortColumn
     * @param array $duplicates
     * @return void
     * @throws SortOrderException
     */
    private function resolveDuplicates(SortableEntity $entity, string $sortColumn, array $duplicates): void
    {
        try {
            foreach ($duplicates as $sortOrder => $count) {
                $this->adjustDuplicateItems($entity, $sortColumn, $sortOrder);
            }
        } catch (Throwable $e) {
            if ($e instanceof SortOrderException) throw $e;

            throw SortOrderException::duplicateResolutionFailed($e->getMessage());
        }
    }

    /**
     * Adjust items with duplicate sort order.
     *
     * @param SortableEntity $entity
     * @param string $sortColumn
     * @param int|string $sortOrder
     * @return void
     * @throws SortOrderException
     */
    private function adjustDuplicateItems(SortableEntity $entity, string $sortColumn, $sortOrder): void
    {
        // Get all records with the specified sort order
        $records = $entity->baseSortQuery()
            ->where($sortColumn, $sortOrder)
            ->orderBy('id')
            ->get();

        $this->incrementSortOrderForDuplicates($records, $sortColumn, $sortOrder);
    }

    /**
     * Increment sort order for duplicate items.
     *
     * @param Collection $records
     * @param string $sortColumn
     * @param int|string $initialSortOrder
     * @return void
     * @throws SortOrderException
     */
    private function incrementSortOrderForDuplicates(Collection $records, string $sortColumn, $initialSortOrder): void
    {
        $newSortOrder = $initialSortOrder;

        foreach ($records->skip(1) as $record) {
            $newSortOrder++;

            try {
                $record->update([$sortColumn => $newSortOrder]);
            } catch (Throwable $e) {
                throw SortOrderException::recordUpdateFailed(
                    $record->id,
                    $e->getMessage()
                );
            }
        }
    }
}
