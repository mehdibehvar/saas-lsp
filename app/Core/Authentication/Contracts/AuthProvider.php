<?php

namespace App\Core\Authentication\Contracts;

use App\Core\Authentication\Exceptions\AuthExceptions;

interface AuthProvider
{
    /**
     * @throws AuthExceptions
     */
    public function login(array $data);

    /**
     * @throws AuthExceptions
     */
    public function register(array $data);

    public function logout();
}
