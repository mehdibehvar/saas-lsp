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

namespace App\Core\User\Http\Controllers\Authentication;

use App\Core\General\Services\ResponseFactory\JsonResponse;
use App\Core\General\Services\ResponseFactory\WebResponse;
use App\Core\General\Utilities\URLTools;
use App\Core\User\Entities\User;
use App\Core\User\Http\Requests\Web\LoginOrRegisterRequest;
use App\Core\User\Http\Requests\Web\LoginRequest;
use App\Core\User\Http\Requests\Web\PreLoginRequest;
use App\Core\User\Services\Auth\AuthService;
use App\Core\User\Services\Auth\AuthUtilities;
use App\Core\User\Services\Auth\Types\AuthException;
use App\Core\User\Services\Auth\Types\AuthType;
use App\Core\User\Services\Auth\Types\UniqueKey;
use App\Core\User\Services\Auth\Validators\RegisterRequest;
use App\Core\User\Utilities\AuthRefererUtility;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class AuthController
{
    public const PANEL_AUTH_REFERER = 'panel_auth_referer';

    public const LOGOUT_REFERER = 'logout_referer';

    public function screen(Request $request)
    {
        AuthRefererUtility::setReferer(
            $request->get('refer', $request->header('referer'))
        );
        $tab = $request->get('tab');

        return WebResponse::view('pages.auth.index', compact('tab'));
    }

    public function preLogin(Request $request)
    {
        PreLoginRequest::validateOrFail($request->all());

        return JsonResponse::success('');
    }

    /**
     * @throws AuthException
     */
    public function login(LoginRequest $request)
    {
        $authType    = $request->get('auth_method');
        $authService = new AuthService(
            UniqueKey::normalize(
                $request->get('input')
            ),
            AuthUtilities::authTypeFromRequest($authType)
        );
        $authResponse = $authService->login(
            (string) $request->get($authType)
        );

        if (!$authResponse->success) {
            return JsonResponse::unprocessableEntity($authResponse->message);
        }

        return JsonResponse::success(
            trans('user::success-messages.logged_in'),
            [
                'token'   => $authResponse->token->token,
                'backUrl' => AuthRefererUtility::getBackUrl(),
            ]
        );
    }

    /**
     * @throws AuthException
     */
    public function register(RegisterRequest $request)
    {
        $authService = new AuthService(
            AuthUtilities::uniqueKeyFromRequest($request),
            AuthUtilities::authTypeFromRequest(
                $request->get('auth_method') ?? 'password'
            )
        );
        $authResponse = $authService->register(
            User::new($request->validated()),
        );

        if (!$authResponse->success) {
            return JsonResponse::unprocessableEntity($authResponse->message);
        }

        if ($request->has('from_hook')) {
            $authResponse->user->update([
                'meta' => [
                    'from_hook' => $request->get('from_hook'),
                ],
            ]);
        }

        return JsonResponse::success(
            trans('user::success-messages.registered'),
            [
                'user_id' => $authResponse->user->id,
                'token'   => $authResponse->token->token,
                'backUrl' => AuthRefererUtility::getBackUrl(),
            ]
        );
    }

    /**
     * @throws AuthException
     */
    public function loginOrRegister(LoginOrRegisterRequest $request)
    {
        $authType    = $request->get('auth_method');
        $authService = new AuthService(
            UniqueKey::normalize(
                $request->get('input')
            ),
            AuthUtilities::authTypeFromRequest($authType)
        );
        $authResponse = $authService->auth(
            (string) $request->get($authType)
        );

        if (!$authResponse->success) {
            return JsonResponse::unprocessableEntity($authResponse->message);
        }

        return JsonResponse::success(
            $authResponse->message,
            [
                'backUrl'            => AuthRefererUtility::getBackUrl(),
                'token'              => $authResponse->token->token,
                'is_user_registered' => $authResponse->isRegistered,
            ]
        );
    }

    public function logout(Request $request)
    {
        $authService = new AuthService(
            UniqueKey::empty(),
            AuthType::OTP
        ); // type is not important!
        $authService->logout(
            AuthUtilities::getBearerToken($request)
        );

        $referer = $request->header('referer');
        $backUrl = $request->cookie(self::LOGOUT_REFERER) ?? (client_url() ?? $referer);

        try {
            // This method throw an exception in tests
            remove_shared_cookie(self::LOGOUT_REFERER);
        } catch (\Throwable $exception) {
            if (!app()->runningUnitTests()) {
                Log::error($exception->getMessage(), compact('exception'));
            }
        }

        if (URLTools::isExternal($backUrl)) {
            return JsonResponse::success(
                trans('user::success-messages.logout'),
                [
                    'success' => true,
                    'backUrl' => $backUrl,
                ]
            );
        }

        return redirect()->to($backUrl);
    }
}
