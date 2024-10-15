<?php

namespace App\Core\User\Http\Responses;

use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use App\Core\User\Services\Auth\AuthUtilities;

class AccessTokenMiddlewareResponse
{
    public static function sessionExpiredResponse(): JsonResponse|RedirectResponse
    {
        if (AuthUtilities::hasWebRoute()) {
            return redirect()->route('auth.login.form');
        }

        return response()->json(
            ['message' => trans('user::error-messages.expired_user_session')],
            401
        );
    }
}
