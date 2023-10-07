<?php

namespace App\Core\Authentication\AuthService;

use App\Core\Authentication\AuthService\Contracts\AuthProvider;
use App\Core\Authentication\AuthService\Exceptions\AuthExceptions;
use App\Core\Authentication\AuthService\Providers\OtpProvider;
use App\Core\Authentication\AuthService\Providers\PasswordProvider;
use App\Core\Authentication\Enums\AuthProviders;

class AuthManager
{
    public function __construct(protected AuthProvider $provider)
    {
    }

    public static function passwordProvider(): self
    {
        return new self(app(PasswordProvider::class));
    }

    public static function otpProvider(): self
    {
        return new self(app(OtpProvider::class));
    }

    public static function providerSelector(string $providerName): self
    {
        return new self(AuthProviders::from($providerName)->getProvider());
    }

    /**
     * @throws AuthExceptions
     */
    public function loginOrRegister(array $data): AuthResponse
    {
        return $this->provider->loginOrRegister($data);
    }

    /**
     * @throws AuthExceptions
     */
    public function register(array $data): AuthResponse
    {
        return $this->provider->register($data);
    }

    /**
     * @throws AuthExceptions
     */
    public function login(array $data): AuthResponse
    {
        return $this->provider->login($data);
    }

    public function logout()
    {
        return $this->provider->logout();
    }
}
