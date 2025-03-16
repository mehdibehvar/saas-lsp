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

use App\Services\SortOrder\Contracts\SortableEntity;

class SortOrderDTO
{
    /**
     * @param SortableEntity          $item          The item whose order is being changed
     * @param int                $newOrder      The new order position
     */
    public function __construct(
        public readonly SortableEntity $item,
        public readonly int            $newOrder,
    ) {
    }
}
