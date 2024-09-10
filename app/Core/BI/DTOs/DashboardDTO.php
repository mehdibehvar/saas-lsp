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

namespace App\Core\BI\DTOs;

class DashboardDTO
{
    public function __construct(
        public string $slug,
        public string $nameEn,
        public string $nameFa,
        public int $order,
        public bool $isActive = true,
        public array $allowedRoles = [],
        public array $allowedUsers = [],
        public array $widgets = [],
    ) {
    }
}
