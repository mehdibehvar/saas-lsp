<?php

namespace App\DTOs;

use App\Models\BaseModel;
use App\Services\SortOrder\Contracts\SortableRepository;

class SortOrderDTO
{
    /**
     * @param BaseModel $item The item whose order is being changed
     * @param int $newOrder The new order position
     * @param string $orderField The name of the order field in the item
     * @param SortableRepository $repository The repository that handles the order changes
     * @param string|int|null $groupId The ID of the group to which the item belongs
     * @param string|null $groupIdField The name of the group ID field in the item
     */
    public function __construct(
        public readonly BaseModel $item,
        public readonly int $newOrder,
        public readonly SortableRepository $repository,
        public readonly string $orderField = 'order',
        public readonly mixed $groupId = null,
        public readonly ?string $groupIdField = null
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
        return $this->item->{$this->orderField};
    }

    /**
     * Check if the order needs to be adjusted.
     *
     * @return bool
     */
    public function needsAdjustment(): bool
    {
        return $this->getCurrentOrder() !== $this->newOrder;
    }

    /**
     * Check if the order is increasing (moving down in the list).
     *
     * @return bool
     */
    public function isIncreasingOrder(): bool
    {
        return $this->getCurrentOrder() < $this->newOrder;
    }
}
