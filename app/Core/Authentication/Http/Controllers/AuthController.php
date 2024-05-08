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

namespace App\Core\Authentication\Http\Controllers;

use App\Core\Authentication\AuthService\AuthManager;
use App\Core\Authentication\AuthService\AuthStore;
use App\Core\Authentication\AuthService\Exceptions\AuthExceptions;
use App\Core\Authentication\Utilities\AuthRefererUtility;
use App\Core\Authentication\Validators\InputValidator;
use App\Core\Authentication\Validators\LoginOrRegisterValidator;
use App\Core\Authentication\Validators\LoginValidator;
use App\Core\Authentication\Validators\RegisterValidator;
use App\Core\General\Services\ResponseFactory\JsonResponse;
use App\Core\General\Services\ResponseFactory\WebResponse;
use App\Core\General\Utilities\StringUtility;
use App\Core\General\Utilities\URLTools;
use App\Core\User\Facades\UserService;
use App\Core\User\Services\Avatar\Avatar;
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
        if (!is_null($request->get('input', null))) {
            $request['input'] = number_to_en(trim($request->get('input')));
            $mobile           = StringUtility::transformMobile($request['input']);
            if (is_valid_mobile($mobile)) {
                $request['input'] = $mobile;
            }
        }

        $validator = InputValidator::fromRequest($request->all());
        if ($validator->hasErrors()) {
            return JsonResponse::unprocessableEntity($validator->errorsForApi()[0]);
        }

        return JsonResponse::success('');
    }

    public function login(Request $request, Avatar $avatar)
    {
        if (!is_null($request->get('input', null))) {
            $request['input'] = number_to_en(trim($request->get('input')));
            $mobile           = StringUtility::transformMobile($request['input']);
            if (is_valid_mobile($mobile)) {
                $request['input'] = $mobile;
            }
        }
        
        $validator = LoginValidator::fromRequest($request->all());
        if ($validator->hasErrors()) {
            return JsonResponse::unprocessableEntity($validator->errorsForApi()[0]);
        }
        $provider = $validator->get('auth_method');
        $data     = $validator->only(['input', 'password', 'otp', 'auth_method']);

        try {
            $response = AuthManager::providerSelector($provider)->login($data);
        } catch (AuthExceptions $e) {
            return JsonResponse::unprocessableEntity($e->getMessage());
        }
        $avatar->setAfterResponse($response->user());

        return JsonResponse::success(
            'با موفقیت وارد شدید.',
            [
                'token'   => $response->userToken(),
                'backUrl' => AuthRefererUtility::getBackUrl(),
            ]
        );
    }

    public function register(Request $request, Avatar $avatar)
    {
        // If this condition isn't checked, in case the mobile value is null, it will be changed to an empty string value.
        if ($request->has('mobile')) {
            $request->merge([
                'mobile' => StringUtility::transformMobile($request->get('mobile')),
            ]);
        }
        $validator = RegisterValidator::fromRequest($request->all());
        if ($validator->hasErrors()) {
            return JsonResponse::unprocessableEntity($validator->errorsForApi()[0]);
        }
        $provider = $validator->get('auth_method');
        $data     = $validator->only(['name', 'display_name', 'national_code', 'username', 'email', 'mobile', 'password', 'sex']);

        try {
            $response = AuthManager::providerSelector($provider)->register($data);
        } catch (AuthExceptions $e) {
            return JsonResponse::unprocessableEntity($e->getMessage());
        }
        $avatar->setAfterResponse($response->user());
        if ($request->has('from_hook')) {
            $response->user()->update([
                'meta' => [
                    'from_hook' => $request->get('from_hook'),
                ],
            ]);
        }

        return JsonResponse::success(
            'شما با موفقیت ثبت نام شدید.',
            [
                'token'   => $response->userToken(),
                'backUrl' => AuthRefererUtility::getBackUrl(),
            ]
        );
    }

    public function loginOrRegister(Request $request)
    {
        if ($request->has('input')) {
            $request['input'] = number_to_en(trim($request->get('input')));
            $mobile           = StringUtility::transformMobile($request['input']);
            if (is_valid_mobile($mobile)) {
                $request['input'] = $mobile;
            }
        }

        $validator = LoginOrRegisterValidator::fromRequest($request->all());
        if ($validator->hasErrors()) {
            return JsonResponse::unprocessableEntity($validator->errorsForApi()[0]);
        }
        $input = $validator->get('input');
        $data  = $validator->only(['input', 'otp', 'password', 'auth_method']);
        // use key:mobile,email,username for User::new();
        $data[is_valid_mobile($input) ? 'mobile' : (is_valid_email($input) ? 'email' : 'username')] = $input;

        try {
            $response = AuthManager::providerSelector($data['auth_method'])->loginOrRegister($data);
        } catch (AuthExceptions $e) {
            return JsonResponse::unprocessableEntity($e->getMessage());
        }

        return JsonResponse::success(
            'با موفقیت وارد شدید.',
            [
                'backUrl'            => AuthRefererUtility::getBackUrl(),
                'token'              => $response->userToken(),
                'is_user_registered' => $response->isRegistered(),
            ]
        );
    }

    public function logout(Request $request, AuthStore $authStore)
    {
        $referer = $request->header('referer');
        $backUrl = $request->cookie(self::panelLogoutReferer) ?? (client_url() ?? $referer);
        remove_shared_cookie(self::panelLogoutReferer);

        if (UserService::userId()) {
            AuthManager::passwordProvider()->logout();
        } else {
            $authStore->forget();
        }

        if (URLTools::isExternal($backUrl)) {
            return JsonResponse::success('خارج شدید.', [
                'success' => true,
                'backUrl' => $backUrl,
            ]);
        }

        return redirect()->to($backUrl);
    }
}
