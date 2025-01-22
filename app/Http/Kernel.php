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

namespace App\Http;

use App\Http\Middleware\AccessControl;
use App\Http\Middleware\AdminAccessMiddleware;
use App\Http\Middleware\AntiXssMiddleware;
use App\Http\Middleware\Authenticate;
use App\Http\Middleware\Authorize;
use App\Http\Middleware\CheckIfLoginAsUserIsNotPlatformOwner;
use App\Http\Middleware\CheckIfUserIsGod;
use App\Http\Middleware\ClientApiKeyAuthorization;
use App\Http\Middleware\EncryptCookies;
use App\Http\Middleware\PreventRequestsDuringMaintenance;
use App\Http\Middleware\RedirectIfAuthenticated;
use App\Http\Middleware\RedirectToLoginIfTokenIsExpired;
use App\Http\Middleware\SetAPIGuard;
use App\Http\Middleware\SetResponseCache;
use App\Http\Middleware\TrackLastActiveAt;
use App\Http\Middleware\TrimStrings;
use App\Http\Middleware\TrustProxies;
use App\Http\Middleware\ValidateSignature;
use App\Http\Middleware\VerifyCsrfToken;
use Illuminate\Auth\Middleware\AuthenticateWithBasicAuth;
use Illuminate\Auth\Middleware\EnsureEmailIsVerified;
use Illuminate\Auth\Middleware\RequirePassword;
use Illuminate\Cookie\Middleware\AddQueuedCookiesToResponse;
use Illuminate\Foundation\Http\Kernel as HttpKernel;
use Illuminate\Foundation\Http\Middleware\ConvertEmptyStringsToNull;
use Illuminate\Foundation\Http\Middleware\ValidatePostSize;
// use Illuminate\Http\Middleware\HandleCors;
use Illuminate\Http\Middleware\SetCacheHeaders;
use Illuminate\Routing\Middleware\SubstituteBindings;
use Illuminate\Routing\Middleware\ThrottleRequests;
use Illuminate\Session\Middleware\AuthenticateSession;
use Illuminate\Session\Middleware\StartSession;
use Illuminate\View\Middleware\ShareErrorsFromSession;
use Laravel\Sanctum\Http\Middleware\EnsureFrontendRequestsAreStateful;

class Kernel extends HttpKernel
{
    /**
     * The application's global HTTP middleware stack.
     *
     * These middleware are run during every request to your application.
     *
     * @var array<int, class-string|string>
     */
    protected $middleware = [
        // \App\Http\Middleware\TrustHosts::class,
        TrustProxies::class,
        // We have CORS on server side, if it's remove we must active this midd again
        //        HandleCors::class,
        PreventRequestsDuringMaintenance::class,
        ValidatePostSize::class,
        TrimStrings::class,
        ConvertEmptyStringsToNull::class,
    ];

    /**
     * The application's route middleware groups.
     *
     * @var array<string, array<int, class-string|string>>
     */
    protected $middlewareGroups = [
        'web' => [
            EncryptCookies::class,
            AddQueuedCookiesToResponse::class,
            StartSession::class,
            ShareErrorsFromSession::class,
            VerifyCsrfToken::class,
            SubstituteBindings::class,
            AccessControl::class,
            AntiXssMiddleware::class,
            //            RouteModulesAuthorization::class,
        ],

        'api' => [
            SetAPIGuard::class,
            EnsureFrontendRequestsAreStateful::class,
            ClientApiKeyAuthorization::class,
            'throttle:api',
            SubstituteBindings::class,
            TrackLastActiveAt::class,
            AccessControl::class,
            AntiXssMiddleware::class,
            AdminAccessMiddleware::class,
        ],
    ];

    /**
     * The application's route middleware.
     *
     * These middleware may be assigned to groups or used individually.
     *
     * @var array<string, class-string|string>
     */
    protected $routeMiddleware = [
        'auth'                           => Authenticate::class,
        'auth.basic'                     => AuthenticateWithBasicAuth::class,
        'auth.session'                   => AuthenticateSession::class,
        'cache.headers'                  => SetCacheHeaders::class,
        'can'                            => Authorize::class,
        'guest'                          => RedirectIfAuthenticated::class,
        'password.confirm'               => RequirePassword::class,
        'signed'                         => ValidateSignature::class,
        'throttle'                       => ThrottleRequests::class,
        'verified'                       => EnsureEmailIsVerified::class,
        'auth.sanctum.login'             => RedirectToLoginIfTokenIsExpired::class,
        'is.god'                         => CheckIfUserIsGod::class,
        'login-as.is-not.platform-owner' => CheckIfLoginAsUserIsNotPlatformOwner::class,
        'client.apikey'                  => ClientApiKeyAuthorization::class,
        'response.cache'                 => SetResponseCache::class,
        'anti_xss'                       => AntiXssMiddleware::class,
    ];
}
