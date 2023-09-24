<?php

namespace App\Core\Authentication\Contracts;

use App\Core\Authentication\Exceptions\AuthExceptions;
use App\Core\Authentication\Service\AuthStore;
use App\Core\User\Entities\User;
use App\Core\User\Facades\UserService;
use Exception;
use Illuminate\Support\Facades\Log;

abstract class AuthProvider
{
    public function __construct(protected AuthStore $store)
    {
    }

    /**
     * @throws AuthExceptions
     */
    public function register(array $data): User
    {
        try {
            $user = User::new($data);
            $user->assignDefaultPosition();
            $token = $user->createToken(config('sanctum.token_name'));
            UserService::loginUsingId($user->id, true);
            $this->store->store($token);
            $user->setRelation('plainTextToken', $token->plainTextToken);
        }catch (Exception $e) {
            Log::error($e->getMessage());
            throw AuthExceptions::registeredFailed();
        }

        return $user;
    }

    public function logout()
    {
        UserService::user()->tokens()?->delete();
        UserService::logout();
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
    abstract public function login(array $data): User;


    /**
     * @throws AuthExceptions
     */
    abstract public function loginOrRegister(array $data): User;
}
