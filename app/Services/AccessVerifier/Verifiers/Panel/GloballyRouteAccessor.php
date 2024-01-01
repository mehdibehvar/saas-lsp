<?php

namespace App\Services\AccessVerifier\Verifiers\Panel;

use App\Core\General\Services\ResponseFactory\AccessResponse;
use App\Services\AccessVerifier\Contracts\BaseVerifier;
use Illuminate\Http\Request;

class GloballyRouteAccessor extends BaseVerifier
{
    private array $globalUrls;

    private array $globalRoutes = [
        // SalesFlow
        'payment.redirect',
        'payment.callback',
        // Auth
        'auth.login.form',
        'auth.pre.login',
        'auth.login',
        'auth.logout',
        'auth.register',
        'auth.loginOrRegister',
        'verification.fields.form',
        'verification.fields.verify',
        'verification.send.code',
        'auth.mobile.update',
        'auth.email.update',
        'auth.reset-password.request',
        'auth.reset-password.verify',
        'auth.reset-password.form',
        'auth.reset-password',
    ];

    public function __construct()
    {
        $this->globalUrls = [
            url('api/documentation'),
        ];
    }

    public function verify(Request $request): AccessResponse
    {
        if ($this->isRequestIn($request, $this->globalRoutes, $this->globalUrls)) {
            return AccessResponse::allow();
        }

        return $this->next($request);
    }
}
