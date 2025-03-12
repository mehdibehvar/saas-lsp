<?php

namespace App\DTOs;

use App\Models\BaseModel;
use App\Services\SortOrder\Contracts\SortableRepository;

class SortOrderDTO
{
    /**
     * @param BaseModel $item The item whose order is being changed
     * @param int $newOrder The new order position
     * @param string $sortingColumn The name of the order field in the item
     * @param SortableRepository $repository The repository that handles the order changes
     */
    public function __construct(
        public readonly BaseModel $item,
        public readonly int $newOrder,
        public readonly SortableRepository $repository,
        public readonly string $sortingColumn = 'order',
    ) {}

    /**
     * Get the item whose order is being changed.
     *
     * @return object
     */
    public function getItem(): object
    {
        return $this->item;
    }

    /**
     * Get the new order position.
     *
     * @return int
     */
    public function getNewOrder(): int
    {
        return $this->newOrder;
    }

    /**
     * Get the repository that handles the order changes.
     *
     * @return object|null
     */
    public function getRepository(): ?object
    {
        return $this->repository;
    }

    /**
     * Get the current order of the item.
     *
     * @return int
     */
    public function getCurrentOrder(): int
    {
        return $this->item->{$this->sortingColumn};
    }

    /**
     * Get the current order of the item.
     *
     * @return string
     */
    public function getSortingColumn(): string
    {
        return $this->sortingColumn;
    }
}
