<?php

namespace App\Core\Authentication\Service\Providers;

use App\Core\Authentication\Contracts\AuthProvider;
use App\Core\Authentication\Contracts\BaseProvider;
use App\Core\Authentication\Exceptions\AuthExceptions;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class PasswordProvider extends BaseProvider implements AuthProvider
{
    /**
     * @throws AuthExceptions
     */
    public function login(array $data)
    {
        $user = $this->findUser($data['input']);
        if (!$user) {
            throw AuthExceptions::userDoesNotExist();
        }
        if (!Hash::check($data['password'], $user->password)) {
            throw AuthExceptions::mobileOrPasswordIsIncorrect();
        }
        $token = $user->createToken(config('sanctum.token_name'));
        Auth::loginUsingId($user->id, true);
        $this->store->store($token);
    }
}
