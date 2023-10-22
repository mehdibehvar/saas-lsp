<?php

namespace App\Core\Authentication\AuthService\Providers;

use App\Core\Authentication\AuthService\AuthResponse;
use App\Core\Authentication\AuthService\Contracts\AuthProvider;
use App\Core\Authentication\AuthService\Exceptions\AuthExceptions;
use App\Core\User\Entities\User;
use App\Core\User\Facades\UserService;
use Illuminate\Support\Facades\Hash;

class PasswordProvider extends AuthProvider
{
    /**
     * @throws AuthExceptions
     */
    public function login(array $data): AuthResponse
    {
        $user = $this->findUser($data['input']);
        if (!$user) {
            throw AuthExceptions::userDoesNotExist();
        }
        if (!Hash::check($data['password'], $user->password)) {
            throw AuthExceptions::mobileOrPasswordIsIncorrect();
        }
        $token = $user->createToken(config('sanctum.token_name'));
        UserService::loginUsingId($user->id, true);
        $this->store->forget();
        $this->store->store($token);

        return new AuthResponse($user, $token->plainTextToken);
    }

    /**
     * @throws AuthExceptions
     */
    public function loginOrRegister(array $data): AuthResponse
    {
        $user = $this->findUser($data['mobile'] ?? $data['email']);

        if ($user && !Hash::check($data['password'], $user->password)) {
            throw AuthExceptions::mobileOrPasswordIsIncorrect();
        }

        $isRegistered = !$user;
        if ($isRegistered) {
            $user = User::new($data);
            $user->update([
                'slug' => $this->userSlugService->makeSlug($user),
            ]);
        }
        $token = $user->createToken(config('sanctum.token_name'));
        UserService::loginUsingId($user->id, true);
        $this->store->forget();
        $this->store->store($token);

        return new AuthResponse($user, $token->plainTextToken, $isRegistered);
    }
}
