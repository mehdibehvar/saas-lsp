<?php

namespace App\Core\Authentication\Service\Providers;

use App\Core\Authentication\Contracts\AuthProvider;
use App\Core\Authentication\Contracts\BaseProvider;
use App\Core\Authentication\Entities\TemporaryCode;
use App\Core\Authentication\Exceptions\AuthExceptions;
use Illuminate\Support\Facades\Auth;

class OtpProvider extends BaseProvider implements AuthProvider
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
        TemporaryCode::verify($data);
        $token = $user->createToken(config('sanctum.token_name'));
        Auth::loginUsingId($user->id, true);
        $this->store->store($token);
    }
}
