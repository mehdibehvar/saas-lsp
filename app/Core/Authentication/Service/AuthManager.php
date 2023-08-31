<?php

namespace App\Core\Authentication\Service;

use App\Core\Authentication\Contracts\AuthProvider;
use App\Core\Authentication\Enums\AuthProviders;
use App\Core\Authentication\Exceptions\AuthExceptions;
use App\Core\Authentication\Service\Providers\OtpProvider;
use App\Core\Authentication\Service\Providers\PasswordProvider;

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
    public function loginOrRegister(array $data)
    {
        return $this->provider->loginOrRegister($data);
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
