<?php

namespace App\Core\Authentication\AuthService\Contracts;

use App\Core\Authentication\AuthService\AuthResponse;
use App\Core\Authentication\AuthService\AuthStore;
use App\Core\Authentication\AuthService\Exceptions\AuthExceptions;
use App\Core\User\Entities\User;
use App\Core\User\Events\UserRegistered;
use App\Core\User\Facades\UserService;
use Exception;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;

abstract class AuthProvider
{
    public function __construct(protected AuthStore $store)
    {
    }

    /**
     * @throws AuthExceptions
     */
    public function register(array $data): AuthResponse
    {
        try {
            $user = User::new($data);
            $user->assignDefaultPosition();
            $token = $user->createToken(config('sanctum.token_name'));
            UserService::loginUsingId($user->id, true);
            $this->store->store($token);
            event(new UserRegistered($user));
        } catch (Exception $exception) {
            Log::error($exception->getMessage(), compact('exception'));
            throw AuthExceptions::registeredFailed();
        }

        return new AuthResponse($user, $token->plainTextToken, true);
    }

    public function logout()
    {
        Auth::user()->tokens()?->delete();
        if (in_array('web', request()->route()->middleware())) {
            UserService::logout();
        }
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

    /**
     * @throws AuthExceptions
     */
    abstract public function login(array $data): AuthResponse;


    /**
     * @throws AuthExceptions
     */
    abstract public function loginOrRegister(array $data): AuthResponse;
}
