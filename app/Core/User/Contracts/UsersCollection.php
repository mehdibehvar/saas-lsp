<?php

declare(strict_types=1);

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

namespace App\Core\User\Contracts;

use App\Contracts\BaseCustomCollection;
use App\Core\User\Entities\User;

class UsersCollection extends BaseCustomCollection
{
    protected function setExpectedClass(): void
    {
        $this->expectedClass = User::class;
    }
}