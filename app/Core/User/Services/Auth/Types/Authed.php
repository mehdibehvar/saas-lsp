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

namespace App\Core\User\Services\Auth\Types;

use App\Core\User\Entities\User;

class Authed
{
    public ?User $user = null;

    public ?AuthToken $token = null;

    public bool $success = false;

    public string $message = '';

    public bool $isRegistered = false;

    public string $redirectPath = '/';
}
