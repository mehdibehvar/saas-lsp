<?php

namespace App\Core\Authentication\Service\Providers;

use App\Core\Authentication\Contracts\AuthProvider;
use App\Core\Authentication\Contracts\BaseProvider;
use App\Core\Authentication\Exceptions\AuthExceptions;
use App\Core\User\Entities\User;

class SocialProvider extends BaseProvider implements AuthProvider
{
    public function login(array $data): User
    {
        // TODO: Implement login() method.
    }

    public function register(array $data): User
    {
        // TODO: Implement register() method.
    }

    public function loginOrRegister(array $data): User
    {
        // TODO: Implement loginOrRegister() method.
    }
}
