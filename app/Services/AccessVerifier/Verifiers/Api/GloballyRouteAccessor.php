<?php

declare(strict_types = 1);

/*
 * This file is part of the LSP API and Panels projects
 *
 * Copyright (c) >= 2023 LSP
 *
 * file that was distributed with this source code.
 *
 * Feel free to edit as you please, and have fun.
 * Please follow OOP, SOLID and linux philosophy in development and becarefull about anti-patterns
 *
 * @CTO Mehrdad Dadkhah <dadkhah.ir@gmail.com>
 */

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
        // Hook
        'cms.api.client.v3.hook-download.store',
        'cms.api.client.v3.hook.show',
        'cms.api.client.v3.hook.signal',
        // CRM
        'api.workflow.form.store',
        // Comment
        'api.commentstore',
        // LMS
        'lms.enrollment.api.client.v3.enrollment.aps',
        // Media
        'core.media.api.admin.v3.media.allowed_configs',
    ];

    public function verify(Request $request): AccessResponse
    {
        if ($this->isRequestIn($request, $this->globalRoutes, $this->globalUrls)) {
            return AccessResponse::allow();
        }

        return $this->next($request);
    }
}
