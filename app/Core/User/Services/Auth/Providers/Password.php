<?php

declare (strict_types = 1);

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

class Password extends AuthProviderAbstract implements AuthHandlerInterface
{
    public function auth(string $pass): Authed
    {
        $resp = new Authed();

        $user = $this->findUser($this->uniqueKey);
        $newUser = false;
        if (null === $user) {
            $keyType          = AuthUtilities::keyType($this->uniqueKey);
            $user             = new User();
            $user->{$keyType} = $this->uniqueKey;
            $user->password   = Hash::make($pass);
            $user->save();
            $newUser = true;
            event(new UserRegistered($user));
        }
        
        if (!$newUser && !Hash::check($pass, $user->password)) {
            $resp->success = false;
            $resp->message = 'The provided password does not match';

            return $resp;
        }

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

        if (!Hash::check($pass, $user->password)) {
            $resp->success = false;
            $resp->message = 'The provided password does not match';

            return $resp;
        }

        $resp->user    = $user;
        $resp->token   = $this->loginUser($user);
        $resp->success = true;
        $resp->message = 'Wellcome';

        return $resp;
    }

    public function register(User $newUser, string $pass): Authed
    {
        $resp = new Authed();

        $newUser->password = Hash::make($pass);
        $newUser->save();

        $resp->user    = $newUser;
        $resp->token   = $this->loginUser($newUser);;
        $resp->success = true;
        $resp->message = 'Wellcome';

        event(new UserRegistered($newUser));

        return $resp;
    }

    public function resetPassword(User $user, string $pass, string $newPass): Authed
    {
        $resp = new Authed();

        if (!Hash::check($pass, $user->password)) {
            $resp->success = false;
            $resp->message = 'The provided password does not match';

            return $resp;
        }

        $user->password = Hash::make($newPass);
        $user->save();

        $resp->user    = $user;
        $resp->token   = $this->loginUser($user);
        $resp->success = true;
        $resp->message = 'Done';

        return $resp;
    }
}
