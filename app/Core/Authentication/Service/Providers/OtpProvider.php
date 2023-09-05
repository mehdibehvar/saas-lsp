<?php

namespace App\Core\Authentication\Service\Providers;

use App\Core\Authentication\Contracts\AuthProvider;
use App\Core\Authentication\Contracts\BaseProvider;
use App\Core\Authentication\Entities\TemporaryCode;
use App\Core\Authentication\Exceptions\AuthExceptions;
use App\Core\Authentication\Utilities\Verification;
use App\Core\User\Entities\User;
use Illuminate\Support\Facades\Auth;

class OtpProvider extends BaseProvider implements AuthProvider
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
        TemporaryCode::verify($data);
        Verification::verifyUserInput($user, $data['input']);
        $token = $user->createToken(config('sanctum.token_name'));
        Auth::loginUsingId($user->id, true);
        $this->store->store($token);
        $user->setRelation('plainTextToken', $token->plainTextToken);

        return $user;
    }

    /**
     * @throws AuthExceptions
     */
    public function loginOrRegister(array $data): User
    {
        TemporaryCode::verify($data);
        $user = $this->findUser($data['input']);
        if (!$user) {
            $user = User::new($data);
            $user->setRelation('isUserRegistered', true);
        }else {
            $user->setRelation('isUserRegistered', false);
        }
        Verification::verifyUserInput($user, $data['input']);
        $token = $user->createToken(config('sanctum.token_name'));
        Auth::loginUsingId($user->id, true);
        $this->store->store($token);
        $user->setRelation('plainTextToken', $token->plainTextToken);

        return $user;
    }
}
