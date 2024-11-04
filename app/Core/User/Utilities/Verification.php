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

namespace App\Core\User\Utilities;

use App\Core\User\Entities\User;
use App\Core\User\Services\Auth\Types\UniqueKey;

class Verification
{
    public static function verifyUserInput(User $user, UniqueKey $uniqueKey): void
    {
        if ($uniqueKey->type->isEmail() && !$user->email_verified) {
            $user->verifyEmail()->save();
        }
        if ($uniqueKey->type->isMobile() && !$user->mobile_verified) {
            $user->verifyMobile()->save();
        }
    }
}
