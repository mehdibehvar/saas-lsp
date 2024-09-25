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

use App\Core\General\Utilities\StringUtility;
use App\Core\Notify\Enums\NotificationChannel;
use App\Core\User\Entities\User;
use App\Core\User\Services\Auth\Contracts\AuthHandlerInterface;
use App\Core\User\Services\Auth\Providers\OTP;
use App\Core\User\Services\Auth\Providers\Password;
use App\Core\User\Services\Auth\Types\Authed;
use App\Core\User\Services\Auth\Types\AuthException;
use App\Core\User\Services\Auth\Types\AuthType;

class AuthService implements AuthHandlerInterface
{
    private AuthHandlerInterface $provider;

    private NotificationChannel $notificationChannel;

    /**
     * @throws AuthException
     */
    public function __construct(
        private string $uniqueKey,
        private ?AuthType $type = null
    ) {
        $this->normalizeUniqueKey();
        $this->setType();
        $this->setProvider();
        $this->setNotificationChannel();
    }

    public static function typeFromKey(string $key): AuthType
    {
        if (is_valid_email($key) || is_valid_mobile($key)) {
            return AuthType::OTP;
        }

        return AuthType::Password;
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

    public function logout(?string $token = null): bool
    {
        return $this->provider->logout($token);
    }

    public function register(User $newUser, string $pass): Authed
    {
        return $this->provider->register($newUser, $pass);
    }

    public function changePassword(User $user, string $pass, string $newPass): Authed
    {
        return $this->provider->changePassword($user, $pass, $newPass);
    }

    public function resetPassword(User $user, string $code, string $pass, string $repeatPassword): Authed
    {
        return $this->provider->resetPassword($user, $code, $pass, $repeatPassword);
    }

    public function sendCode(?User $user = null): void
    {
        $this->provider->sendCode($user);
    }

    public function getNotificationChannel(): NotificationChannel
    {
        return $this->notificationChannel;
    }

    /**
     * @throws AuthException
     */
    private function setProvider(): void
    {
        $this->provider = match ($this->type) {
            AuthType::OTP      => new OTP($this->uniqueKey),
            AuthType::Password => new Password($this->uniqueKey),
            // AuthType::Social => new Social(),
            default => throw new AuthException('Invalid auth type!'),
        };
    }

    private function setNotificationChannel(): void
    {
        if (is_valid_mobile($this->uniqueKey)) {
            $this->notificationChannel = NotificationChannel::SMS;

            return;
        }

        if (is_valid_email($this->uniqueKey)) {
            $this->notificationChannel = NotificationChannel::EMAIL;

            return;
        }

        $this->notificationChannel = NotificationChannel::INAPP;
    }

    private function normalizeUniqueKey(): void
    {
        $this->uniqueKey = number_to_en(trim($this->uniqueKey));
        $mobile          = StringUtility::transformMobile($this->uniqueKey);
        if (is_valid_mobile($mobile)) {
            $this->uniqueKey = $mobile;
        }
    }

    private function setType(): void
    {
        if (null !== $this->type) {
            return;
        }

        $this->type = self::typeFromKey($this->uniqueKey);
    }
}
