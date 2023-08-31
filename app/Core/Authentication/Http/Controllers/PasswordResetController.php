<?php

namespace App\Core\Authentication\Http\Controllers;

use App\Core\General\Services\ResponseFactory\WebResponse;
use App\Core\User\Entities\User;
use App\Core\User\Facades\UserService;

class PasswordResetController
{
    public function resetPasswordForm()
    {
        /* @var User $user */
        $user = UserService::user();
        if (!$user->canResetPassword()) {
            return WebResponse::redirect('dashboard');
        }

        return view('pages.auth.password-reset-form');
    }
}
