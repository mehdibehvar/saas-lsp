<?php

namespace App\Core\Authentication\Service\Providers;

use App\Core\Authentication\Contracts\AuthProvider;
use App\Core\Authentication\Contracts\BaseProvider;
use App\Core\Authentication\Exceptions\AuthExceptions;

class SocialProvider extends BaseProvider implements AuthProvider
{
    public function login(array $data)
    {
        // TODO: Implement login() method.
    }

    public function register(array $data)
    {
        // TODO: Implement register() method.
    }
}
