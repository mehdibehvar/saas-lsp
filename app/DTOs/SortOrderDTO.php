<?php

namespace App\DTOs;

use App\Services\SortOrder\Contracts\SortableRepository;

class SortOrderDTO
{
    /**
     * @param object $item The item whose order is being changed
     * @param int $newOrder The new order position
     * @param string $orderField The name of the order field in the item
     * @param SortableRepository $repository The repository that handles the order changes
     * @param string|int|null $groupId The ID of the group to which the item belongs
     * @param string|null $groupIdField The name of the group ID field in the item
     */
    public function __construct(
        private readonly object $item,
        private readonly int $newOrder,
        private readonly SortableRepository $repository,
        private readonly string $orderField = 'order',
        private readonly mixed $groupId = null,
        private readonly ?string $groupIdField = null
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
     * Get the ID of the group to which the item belongs.
     * If groupId is not explicitly set but groupIdField is,
     * this method will extract the groupId from the item.
     *
     * @return mixed
     */
    public function getGroupId(): mixed
    {
        if ($this->groupId !== null) {
            return $this->groupId;
        }

        if ($this->groupIdField !== null) {
            return $this->item->{$this->groupIdField};
        }

        return null;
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

    public function getRepositoryMethodName(): string
    {
        return $this->isIncreasingOrder()
            ? 'decreaseOrderBetween'
            : 'increaseOrderBetween';
    }
}
