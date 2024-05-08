<?php

declare(strict_types=1);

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

namespace App\Services\AccessVerifier\Verifiers\Panel;

use App\Core\General\Services\ResponseFactory\AccessResponse;
use App\Services\AccessVerifier\Contracts\BaseVerifier;
use Illuminate\Http\Request;

class GloballyRouteAccessor extends BaseVerifier
{
    private array $globalUrls;

    private array $globalRoutes = [
        // SalesFlow
        'payment.pay',
        'payment.verify',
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
        'cms.hook.download',
        'lottory.start',
        'support.topic.list',
        'support.topic.store',
        'support.topic.screen',
        'support.topic.like',
        'support.topic.reply',
        'support.topic.reply.update',
        'support.topic.reply.like',
        'okb.topic.list',
        'okb.topic.store',
        'okb.topic.screen',
        'okb.topic.like',
        'okb.topic.reply',
        'okb.topic.reply.update',
        'okb.topic.reply.like',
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
