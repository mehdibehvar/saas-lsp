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

namespace App\Core\User\Services\Auth\Providers;

use App\Core\User\Entities\User;
use App\Core\User\Services\Auth\Contracts\AuthHandlerInterface;
use App\Core\User\Services\Auth\Contracts\AuthProviderAbstract;
use App\Core\User\Services\Auth\Types\Authed;

class OTP extends AuthProviderAbstract implements AuthHandlerInterface
{
    public function auth(string $password): Authed
    {
        if (false === $this->otpService->check($this->uniqueKey, $password)) {
            return $this->failedResponse(
                trans('user::error-messages.invalid_otp_message')
            );
        }

        $user         = $this->findUser($this->uniqueKey);
        $isRegistered = false;
        if (null === $user) {
            $user         = $this->registerUser();
            $isRegistered = true;
        }

        $this->userVerifications($user);
        $user->save();

        return $this->successResponse($user, null, $isRegistered);
    }

    public function login(string $password): Authed
    {
        $user = $this->findUser($this->uniqueKey);
        if (null === $user) {
            return $this->failedResponse(
                trans('user::error-messages.user_not_found')
            );
        }

        if (false === $this->otpService->check($this->uniqueKey, $password)) {
            return $this->failedResponse(
                trans('user::error-messages.invalid_otp_message')
            );
        }

        $this->userVerifications($user);
        $user->save();

        return $this->successResponse($user);
    }

    public function changePassword(
        User $user,
        string $pass,
        string $newPass
    ): Authed {
        if (false === $this->otpService->check($this->uniqueKey, $pass)) {
            return $this->failedResponse(
                trans('user::error-messages.invalid_otp_message')
            );
        }

        $this->changeUserPassword($user, $newPass);
        $this->userVerifications($user);
        $user->save();

        return $this->changePasswordResponse($user);
    }
}
