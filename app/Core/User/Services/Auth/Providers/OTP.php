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
use App\Core\User\Events\UserRegistered;
use App\Core\User\Services\Auth\AuthUtilities;
use App\Core\User\Services\Auth\Contracts\AuthHandlerInterface;
use App\Core\User\Services\Auth\Contracts\AuthProviderAbstract;
use App\Core\User\Services\Auth\Types\Authed;
use Illuminate\Support\Facades\Hash;

class OTP extends AuthProviderAbstract implements AuthHandlerInterface
{
    public function auth(string $pass): Authed
    {
        $resp = new Authed();

        $otpCheck = $this->checkOTPCode($pass);
        if (!$otpCheck) {
            $resp->message = 'invalid OTP code!';

            return $resp;
        }

        $user = $this->findUser($this->uniqueKey);
        if (null === $user) {
            $user = new User();

            $keyType          = AuthUtilities::keyType($this->uniqueKey);
            $user->{$keyType} = $this->uniqueKey;
            $this->userVerifications($user);

            event(new UserRegistered($user));
        }
        $this->userVerifications($user);

        $resp->user    = $user;
        $resp->token   = $this->loginUser($user);
        $resp->success = true;
        $resp->message = 'Wellcome';

        return $resp;
    }

    public function login(string $pass): Authed
    {
        $resp = new Authed();

        $user = $this->findUser($this->uniqueKey);
        if (!$user) {
            $resp->message = 'user not found!';

            return $resp;
        }

        $otpCheck = $this->checkOTPCode($pass);
        if (!$otpCheck) {
            $resp->message = 'invalid OTP code!';

            return $resp;
        }
        $this->userVerifications($user);

        $resp->user    = $user;
        $resp->token   = $this->loginUser($user);
        $resp->success = true;
        $resp->message = 'Wellcome';

        return $resp;
    }

    public function register(User $newUser, string $pass): Authed
    {
        $resp = new Authed();

        $otpCheck = $this->checkOTPCode($pass);
        if (!$otpCheck) {
            $resp->message = 'invalid OTP code!';

            return $resp;
        }

        $user          = $this->findUser($this->uniqueKey);
        $resp->message = 'Wellcome. You has user before!';

        if (null === $user) {
            $user = $newUser;
            event(new UserRegistered($user));
            $resp->message = 'Wellcome. You are in out world!';
        }
        $this->userVerifications($user);

        $resp->user    = $user;
        $resp->token   = $this->loginUser($user);
        $resp->success = true;

        return $resp;
    }

    public function resetPassword(User $user, string $pass, string $newPass): Authed
    {
        $resp = new Authed();

        $otpCheck = $this->checkOTPCode($pass);
        if (!$otpCheck) {
            $resp->message = 'invalid OTP code!';

            return $resp;
        }

        $user->password = Hash::make($newPass);
        $user->save();

        $this->userVerifications($user);

        $resp->user    = $user;
        $resp->token   = $this->loginUser($user);
        $resp->success = true;
        $resp->message = 'Done';

        return $resp;
    }
}
