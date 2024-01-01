<?php

namespace App\Services\AccessVerifier\Verifiers;

use App\Core\User\Facades\UserService;
use App\Core\General\Services\ResponseFactory\AccessResponse;
use App\Services\AccessVerifier\Contracts\BaseVerifier;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class GuestUserDenieder extends BaseVerifier
{
    public function __construct(private readonly ?string $guard = null)
    {
    }

    public function verify(Request $request): AccessResponse
    {
        if (!UserService::check($this->guard)) {
            return AccessResponse::deny('شما وارد نشده اید!', 'auth.login.form');
        }

        return $this->next($request);
    }
}
