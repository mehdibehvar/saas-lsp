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

namespace App\Core\Access\Http\Filters;

use App\Core\Access\Entities\Role;
use App\Core\General\Contracts\EntityFilter;

class RolesFilter extends EntityFilter
{
    public function __construct()
    {
        $this->query = Role::query();
    }

    public function search(?string $keyword): self
    {
        $this->query
            ->search($keyword)
            ->orWhereJsonContains('permissions', "%{$keyword}%")
        ;

        return $this;
    }
}
