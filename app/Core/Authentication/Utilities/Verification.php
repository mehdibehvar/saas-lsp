<?php

namespace App\Core\Authentication\Utilities;

use App\Core\User\Entities\User;

class Verification
{
    public static function verifyUserInput(User $user, $input): void
    {
        if (is_valid_email($input) && !$user->emailVerified()) {
            $user->verifyEmail()->save();
        }
        if (is_valid_mobile($input) && !$user->mobileVerified()) {
            $user->verifyMobile()->save();
        }
    }
}
