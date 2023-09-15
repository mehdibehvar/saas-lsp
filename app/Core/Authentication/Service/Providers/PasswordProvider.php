<?php

namespace App\Core\Authentication\Service\Providers;

use App\Core\Authentication\Contracts\AuthProvider;
use App\Core\Authentication\Exceptions\AuthExceptions;
use App\Core\User\Entities\User;
use App\Core\User\Facades\UserService;
use Illuminate\Support\Facades\Hash;

class PasswordProvider extends AuthProvider
{
    /**
     * @throws AuthExceptions
     */
    public function login(array $data): User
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
        $user->setRelation('plainTextToken', $token->plainTextToken);

        return $user;
    }

    /**
     * @throws AuthExceptions
     */
    public function loginOrRegister(array $data): User
    {
        $user = $this->findUser($data['mobile'] ?? $data['email']);
        if ($user && !Hash::check($data['password'], $user->password)) {
            throw AuthExceptions::mobileOrPasswordIsIncorrect();
        }
        if (!$user) {
            $user = User::new($data);
            $user->setRelation('isUserRegistered', true);
        }else {
            $user->setRelation('isUserRegistered', false);
        }
        $token = $user->createToken(config('sanctum.token_name'));
        UserService::loginUsingId($user->id, true);
        $this->store->forget();
        $this->store->store($token);
        $user->setRelation('plainTextToken', $token->plainTextToken);

        return $user;
    }
}
