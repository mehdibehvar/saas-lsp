<?php

declare(strict_types = 1);

/*
 * This file is part of the LSP API and Panels projects
 *
 * Copyright (c) >= 2023 LSP
 *
 * file that was distributed with this source code.
 *
 * Feel free to edit as you please, and have fun.
 * Please follow OOP, SOLID and linux philosophy in development and becarefull about anti-patterns
 *
 * @CTO Mehrdad Dadkhah <dadkhah.ir@gmail.com>
 */

namespace App\Core\User\Services\Auth;

use App\Core\User\Entities\User;
use App\Core\User\Services\Auth\Contracts\AuthHandlerInterface;
use App\Core\User\Services\Auth\Providers\OTP;
use App\Core\User\Services\Auth\Providers\Password;
use App\Core\User\Services\Auth\Types\Authed;
use App\Core\User\Services\Auth\Types\AuthException;
use App\Core\User\Services\Auth\Types\AuthType;
use App\Core\User\Services\Auth\Types\UniqueKey;
use App\Core\User\Services\OTPService\OTPResponse;

class AuthService implements AuthHandlerInterface
{
    private AuthHandlerInterface $provider;

    /**
     * @throws AuthException
     */
    public function __construct(
        private UniqueKey $uniqueKey,
        private ?AuthType $type = null
    ) {
        $this->setType();
        $this->setProvider();
    }

    /**
     * login or register user.
     */
    public function auth(string $pass): Authed
    {
        return $this->provider->auth($pass);
    }

    public function login(string $pass): Authed
    {
        return $this->provider->login($pass);
    }

    public function loginAsAnother(User $user): Authed
    {
        return $this->provider->loginAsAnother($user);
    }

    public function logout(?string $token = null): bool
    {
        return $this->provider->logout($token);
    }

    public function register(User $newUser): Authed
    {
        return $this->provider->register($newUser);
    }

    public function changePassword(
        User $user,
        string $pass,
        string $newPass
    ): Authed {
        return $this->provider->changePassword($user, $pass, $newPass);
    }

    public function resetPassword(
        User $user,
        string $code,
        string $pass,
        string $repeatPassword
    ): Authed {
        return $this->provider->resetPassword(
            $user,
            $code,
            $pass,
            $repeatPassword
        );
    }

    public function sendCode(
        ?User $user = null
    ): OTPResponse {
        return $this->provider->sendCode($user);
    }

    /**
     * @throws AuthException
     */
    private function setProvider(): void
    {
        $this->provider = match ($this->type) {
            AuthType::OTP => resolve(OTP::class, [
                'uniqueKey' => $this->uniqueKey,
            ]),
            AuthType::Password => resolve(Password::class, [
                'uniqueKey' => $this->uniqueKey,
            ]),
            // AuthType::Social => new Social(),
            default => throw AuthException::invalidAuthType(),
        };
    }

    private function setType(): void
    {
        if (null !== $this->type) {
            return;
        }

        $this->type = $this->uniqueKey->type->getAuthenticationProvider();
    }
}
