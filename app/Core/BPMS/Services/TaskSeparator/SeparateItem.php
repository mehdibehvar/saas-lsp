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

namespace App\Core\BPMS\Services\TaskSeparator;

use Illuminate\Database\Eloquent\Collection;

class SeparateItem
{
    public bool $isFinal = false;

    public bool $isMerged = false;

    public function __construct(
        public readonly string $uniqueKey,
        public readonly string $title,
        public readonly Collection $tasks,
        public readonly int $totalCount,
        public readonly float $totalProductPrice,
        public readonly string $route,
    ) {
    }
}
