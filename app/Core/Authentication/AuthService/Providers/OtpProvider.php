<?php

namespace App\Core\Authentication\AuthService\Providers;

use App\Core\Authentication\AuthService\AuthResponse;
use App\Core\Authentication\AuthService\AuthStore;
use App\Core\Authentication\AuthService\Contracts\AuthProvider;
use App\Core\Authentication\AuthService\Exceptions\AuthExceptions;
use App\Core\Authentication\Entities\TemporaryCode;
use App\Core\Authentication\Utilities\Verification;
use App\Core\User\Entities\User;
use App\Core\User\Facades\UserService;

class OtpProvider extends AuthProvider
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
        TemporaryCode::verify($data);
        Verification::verifyUserInput($user, $data['input']);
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
        TemporaryCode::verify($data);
        $user = $this->findUser($data['input']);
        $isRegistered = !$user;
        if ($isRegistered) {
            $user = User::new($data);
            $user->update([
                'slug' => $this->userSlugService->makeSlug($user),
            ]);
        }
        Verification::verifyUserInput($user, $data['input']);
        $token = $user->createToken(config('sanctum.token_name'));
        UserService::loginUsingId($user->id, true);
        $this->store->forget();
        $this->store->store($token);

        return new AuthResponse($user, $token->plainTextToken, $isRegistered);
    }
}
