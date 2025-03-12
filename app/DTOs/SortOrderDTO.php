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

namespace App\DTOs;

use App\Models\BaseModel;

class SortOrderDTO
{
    /**
     * @param BaseModel          $item          The item whose order is being changed
     * @param int                $newOrder      The new order position
     * @param string             $sortingColumn The name of the order field in the item
     */
    public function __construct(
        public readonly BaseModel $item,
        public readonly int $newOrder,
        public readonly string $sortingColumn = 'order',
    ) {
    }

    /**
     * Get the item whose order is being changed.
     */
    public function getItem(): object
    {
        return $this->item;
    }

    /**
     * Get the new order position.
     */
    public function getNewOrder(): int
    {
        return $this->newOrder;
    }

    /**
     * Get the current order of the item.
     */
    public function getCurrentOrder(): int
    {
        return $this->item->{$this->sortingColumn};
    }

    /**
     * Get the sorting column
     */
    public function getSortingColumn(): string
    {
        return $this->sortingColumn;
    }
}
