<?php

namespace App\Core\Authentication\Contracts;

use App\Core\Authentication\Exceptions\AuthExceptions;
use App\Core\Authentication\Service\AuthStore;
use App\Core\User\Entities\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

abstract class BaseProvider
{
    public function __construct(protected AuthStore $store)
    {
    }

    public function register(array $data)
    {
        $user = User::new($data);
        $user->assignDefaultPosition();
        $token = $user->createToken(config('sanctum.token_name'));
        Auth::loginUsingId($user->id, true);
        $this->store->store($token);
    }

    public function logout()
    {
        Auth::user()->tokens()?->delete();
        Auth::logout();
        $this->store->forget();
    }

    public function findUser(string $input): ?User
    {
        return User::query()
            ->where('mobile', $input)
            ->orWhere('email', $input)
            ->orWhere('username', $input)
            ->orWhere('national_code', $input)
            ->first();
    }
}
