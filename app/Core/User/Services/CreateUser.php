<?php

namespace App\Core\User\Services;

use App\Core\User\DTOs\UserDTO;
use App\Core\User\Entities\User;

class CreateUser
{
    public function execute(UserDTO $data): User
    {
        $user = new User();
        $user->mobile = $data->mobile;
        $user->email = $data->email;
        $user->username = $data->username;
        $user->national_code = $data->national_code;
        $user->display_name = $data->display_name;
        $user->real_name = $data->real_name;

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
