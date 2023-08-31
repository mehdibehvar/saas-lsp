<?php

namespace App\Core\Authentication\Service;

use App\Core\Authentication\Contracts\AuthProvider;
use App\Core\Authentication\Enums\AuthProviders;
use App\Core\Authentication\Exceptions\AuthExceptions;
use App\Core\Authentication\Service\Providers\PasswordProvider;

class AuthManager
{
    public function __construct(protected AuthProvider $provider)
    {
    }

    public static function defaultProvider(): self
    {
        return new self(app(PasswordProvider::class));
    }

    public static function providerSelector(string $providerName): self
    {
        return new self(AuthProviders::from($providerName)->getProvider());
    }

    /**
     * @throws AuthExceptions
     */
    public function register(array $data)
    {
        return $this->provider->register($data);
    }

    /**
     * @throws AuthExceptions
     */
    public function login(array $data)
    {
        return $this->provider->login($data);
    }

    public function logout()
    {
        return $this->provider->logout();
    }
}
