<?php

namespace Services\User\AuthService\PasswordBased;

use Illuminate\Http\Request;
use Services\User\AuthService\Authentication;
use Services\User\AuthService\PasswordBased\Handlers\Login;
use Services\User\AuthService\PasswordBased\Handlers\Registration;

class PasswordBasedAuthentication implements Authentication
{
    public function login(Request $request)
    {
        return new Login($request);
    }

    public function register(Request $request)
    {
        return new Registration($request);
    }
}
