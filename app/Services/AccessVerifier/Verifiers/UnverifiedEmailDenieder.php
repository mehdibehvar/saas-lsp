<?php

namespace App\Services\AccessVerifier\Verifiers;

use App\Core\General\Services\ResponseFactory\AccessResponse;
use App\Core\User\Facades\UserService;
use App\Services\AccessVerifier\Contracts\BaseVerifier;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class UnverifiedEmailDenieder extends BaseVerifier
{
    public function __construct(private readonly ?string $guard = null)
    {
    }

    public function verify(Request $request): AccessResponse
    {
        $user = UserService::user($this->guard);
        if (in_array('email', get_verification_fields()) && !$user->emailVerified()) {
            return AccessResponse::deny(
                'موبایل خود را تایید کنید.',
                'verification.fields.form'
            );
        }

        return $this->next($request);
    }
}
