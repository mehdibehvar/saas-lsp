<?php

namespace Services\User\AuthService\PasswordBase;

use Illuminate\Http\Request;
use Services\User\AuthService\Authentication;
use Services\User\AuthService\PasswordBase\Handlers\Login;
use Services\User\AuthService\PasswordBase\Handlers\Registration;

class PasswordBaseAuthentication implements Authentication
{
    public function login(Request $request)
    {
        return new Login();
    }

    public function register(Request $request)
    {
        return new Registration();
    }
}
