<?php

namespace App\Core\Authentication\Contracts;

use App\Core\Authentication\Exceptions\AuthExceptions;
use App\Core\User\Entities\User;

interface AuthProvider
{
    /**
     * @throws AuthExceptions
     */
    public function login(array $data): User;

    /**
     * @throws AuthExceptions
     */
    public function register(array $data): User;

    /**
     * @throws AuthExceptions
     */
    public function loginOrRegister(array $data): User;

    public function logout();
}
