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

namespace App\Core\Notify\Services\InstantNotify\DTOs;

class BundleDto
{
    public function __construct(
        private readonly int $size,
        private readonly int $delay,
    ) {
    }

    public function getSize(): int
    {
        return $this->size;
    }

    public function getDelay(): int
    {
        return $this->delay;
    }
}
