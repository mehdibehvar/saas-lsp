<?php

namespace App\Services\AccessVerifier\Verifiers\Api;

use App\Core\General\Services\ResponseFactory\AccessResponse;
use App\Services\AccessVerifier\Contracts\BaseVerifier;
use Illuminate\Http\Request;

class GloballyRouteAccessor extends BaseVerifier
{
    private array $globalUrls = [];

    private array $globalRoutes = [
        // Auth
        'api.auth.pre.login',
        'api.auth.login',
        'api.auth.logout',
        'api.auth.register',
        'api.auth.loginOrRegister',
        'api.auth.reset-password.reset',
        'api.auth.reset-password.verify',
        'api.auth.send.verification.code',
        'api.auth.verify.verification.code',
        // CMS
        'api.cms.signal',
        // CMS
        'api.workflow.form.store',
        'api.comment.store',
    ];

    public function verify(Request $request): AccessResponse
    {
        if ($this->isRequestIn($request, $this->globalRoutes, $this->globalUrls)) {
            return AccessResponse::allow();
        }

        return $this->next($request);
    }
}
