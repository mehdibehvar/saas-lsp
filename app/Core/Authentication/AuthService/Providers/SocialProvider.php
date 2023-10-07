<?php

namespace App\Core\Authentication\AuthService\Providers;

use App\Core\Authentication\AuthService\AuthResponse;
use App\Core\Authentication\AuthService\Contracts\AuthProvider;

class SocialProvider extends AuthProvider
{
    public function login(array $data): AuthResponse
    {
        // TODO: Implement login() method.
    }

    public function register(array $data): AuthResponse
    {
        // TODO: Implement register() method.
    }

    public function loginOrRegister(array $data): AuthResponse
    {
        // TODO: Implement loginOrRegister() method.
    }
}
