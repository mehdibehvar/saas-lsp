<?php

namespace App\Core\Authentication\AuthService\Contracts;

use App\Core\Authentication\AuthService\AuthResponse;
use App\Core\Authentication\AuthService\AuthStore;
use App\Core\Authentication\AuthService\Exceptions\AuthExceptions;
use App\Core\User\Entities\User;
use App\Core\User\Facades\UserService;
use App\Core\User\Services\UserSlugService;
use Exception;
use Illuminate\Support\Facades\Log;
//TODO refactor this
abstract class AuthProvider
{
    protected UserSlugService $userSlugService;

    public function __construct(protected AuthStore $store)
    {
        $this->userSlugService = new UserSlugService();
    }

    /**
     * @throws AuthExceptions
     */
    public function register(array $data): AuthResponse
    {
        try {
            $user = User::new($data);
            $user->update([
                'slug' => $this->userSlugService->makeSlug($user),
            ]);
            $user->assignDefaultPosition();
            $token = $user->createToken(config('sanctum.token_name'));
            UserService::loginUsingId($user->id, true);
            $this->store->store($token);
        } catch (Exception $e) {
            Log::error($e->getMessage());
            throw AuthExceptions::registeredFailed();
        }

        return new AuthResponse($user, $token->plainTextToken, true);
    }

    public function logout()
    {
        UserService::user()->tokens()?->delete();
        if (request()->hasCookie(AuthStore::AuthTokenName)) {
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
