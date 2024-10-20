<?php

declare (strict_types = 1);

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
use App\Core\General\Utilities\OrNull;
use App\Core\General\Utilities\StringUtility;
use App\Core\General\Utilities\URLTools;
use App\Core\User\Entities\User;
use App\Core\User\Http\Requests\Web\LoginOrRegisterRequest;
use App\Core\User\Http\Requests\Web\LoginRequest;
use App\Core\User\Http\Requests\Web\PreLoginRequest;
use App\Core\User\Services\Auth\AuthService;
use App\Core\User\Services\Auth\AuthUtilities;
use App\Core\User\Services\Auth\Types\AuthType;
use App\Core\User\Services\Auth\Validators\RegisterRequest;
use App\Core\User\Utilities\AuthRefererUtility;
use App\Core\User\Validators\Authentication\RegisterValidator;
use Illuminate\Http\Request;

class AuthController
{
    public const panelAuthReferer = 'panel_auth_referer';

    public const panelLogoutReferer = 'logout_referer';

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
        if (!is_null($request->get('input'))) {
            $request['input'] = number_to_en(trim($request->get('input')));
            $mobile           = StringUtility::transformMobile($request['input']);
            if (is_valid_mobile($mobile)) {
                $request['input'] = $mobile;
            }
        }
        PreLoginRequest::validateOrFail($request->all());

        return JsonResponse::success('');
    }

    /**
     * @throws \App\Core\User\Services\Auth\Types\AuthException
     */
    public function login(LoginRequest $request)
    {
        if (!is_null($request->get('input'))) {
            $request['input'] = number_to_en(trim($request->get('input')));
            $mobile           = StringUtility::transformMobile($request['input']);
            if (is_valid_mobile($mobile)) {
                $request['input'] = $mobile;
            }
        }

        $authType = $request->get('auth_method');
        $authService = new AuthService(
            $request->get('input'),
            AuthUtilities::authTypeFromRequest($authType)
        );
        $authResponse = $authService->login(
            (string) $request->get($authType)
        );

        if (! $authResponse->success) {
            return JsonResponse::unprocessableEntity($authResponse->message);
        }

        return JsonResponse::success(
            'با موفقیت وارد شدید.',
            [
                'token'   => $authResponse->token->token,
                'backUrl' => AuthRefererUtility::getBackUrl(),
            ]
        );
    }

    /**
     * @throws \App\Core\User\Services\Auth\Types\AuthException
     */
    public function register(RegisterRequest $request)
    {
        // If this condition isn't checked, in case the mobile value is null, it will be changed to an empty string value.
        if (!is_null($request->get('input'))) {
            $request->merge([
                'mobile' => StringUtility::transformMobile($request->get('mobile')),
            ]);
        }
        $authService = new AuthService(
            AuthUtilities::uniqueKeyFromRequest($request),
            AuthUtilities::authTypeFromRequest(
                $request->get('auth_method') ?? 'password'
            )
        );
        $authResponse = $authService->register(
            User::new($request->validated()),
        );

        if (! $authResponse->success) {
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
            'شما با موفقیت ثبت نام شدید.',
            [
                'token'   => $authResponse->token->token,
                'backUrl' => AuthRefererUtility::getBackUrl(),
            ]
        );
    }

    /**
     * @throws \App\Core\User\Services\Auth\Types\AuthException
     */
    public function loginOrRegister(LoginOrRegisterRequest $request)
    {
        if (!is_null($request->get('input'))) {
            $request['input'] = number_to_en(trim($request->get('input')));
            $mobile           = StringUtility::transformMobile($request['input']);
            if (is_valid_mobile($mobile)) {
                $request['input'] = $mobile;
            }
        }

        $authType = $request->get('auth_method');
        $authService = new AuthService(
            $request->get('input'),
            AuthUtilities::authTypeFromRequest($authType)
        );
        $authResponse = $authService->auth(
            (string) $request->get($authType)
        );

        if (! $authResponse->success) {
            return JsonResponse::unprocessableEntity($authResponse->message);
        }

        return JsonResponse::success(
            'با موفقیت وارد شدید.',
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
            '',
            AuthType::OTP
        ); // type is not important!
        $authService->logout(
            OrNull::stringOrNull($request->get('authorization'))
        );

        $referer = $request->header('referer');
        $backUrl = $request->cookie(self::panelLogoutReferer) ?? (client_url() ?? $referer);
        remove_shared_cookie(self::panelLogoutReferer);

        if (URLTools::isExternal($backUrl)) {
            return JsonResponse::success('خارج شدید.', [
                'success' => true,
                'backUrl' => $backUrl,
            ]);
        }

        return redirect()->to($backUrl);
    }
}
