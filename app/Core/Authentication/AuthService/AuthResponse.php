<?php

namespace App\Core\Authentication\AuthService;

use App\Core\User\Entities\User;

class AuthResponse
{
    public function __construct(
        private readonly User   $user,
        private readonly string $userToken,
        private readonly bool   $isRegistered = false
    )
    {
    }

    public function user(): User
    {
        return $this->user;
    }

    public function userToken(): string
    {
        return $this->userToken;
    }

    public function isRegistered(): bool
    {
        return $this->isRegistered;
    }


}
