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

namespace App\Core\User\Services;

use App\Core\User\DTOs\UserDTO;
use App\Core\User\Entities\User;

class CreateUser
{
    public function execute(UserDTO $data): User
    {
        $user                = new User();
        $user->mobile        = $data->mobile;
        $user->email         = $data->email;
        $user->username      = $data->username;
        $user->national_code = $data->nationalCode;
        $user->display_name  = $data->displayName;
        $user->real_name     = $data->realName;

        if ($data->isMobileVerified) {
            $user->verifyMobile();
        }
        if ($data->isEmailVerified) {
            $user->verifyMobile();
        }
        $user->save();

        return $user;
    }
}
