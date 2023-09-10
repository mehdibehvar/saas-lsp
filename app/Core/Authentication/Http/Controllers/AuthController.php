<?php

namespace App\Core\Authentication\Http\Controllers;

use App\Core\Authentication\Exceptions\AuthExceptions;
use App\Core\Authentication\Service\AuthManager;
use App\Core\Authentication\Validators\LoginOrRegisterValidator;
use App\Core\Authentication\Validators\LoginValidator;
use App\Core\Authentication\Validators\RegisterValidator;
use App\Core\General\Services\ResponseFactory\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cookie;

class AuthController
{
    public function login(Request $request)
    {
        $validator = LoginValidator::fromRequest($request->all());
        if ($validator->hasErrors()) {
            return JsonResponse::unprocessableEntity($validator->errorsForApi()[0]);
        }
        $provider = $validator->get('auth_method');
        $data = $validator->only(['input', 'password', 'otp', 'auth_method']);

        try {
            $user = AuthManager::providerSelector($provider)->login($data);
        } catch (AuthExceptions $e) {
            return JsonResponse::unprocessableEntity($e->getMessage());
        }

        return JsonResponse::success(
            'با موفقیت وارد شدید.',
            ['token' => $user->getRelation('plainTextToken')]
        );
    }

    public function register(Request $request)
    {
        $validator = RegisterValidator::fromRequest($request->all());
        if ($validator->hasErrors()) {
            return JsonResponse::unprocessableEntity($validator->errorsForApi()[0]);
        }
        $provider = $validator->get('auth_method');
        $data = $validator->only(['name', 'display_name', 'national_code', 'username', 'email', 'mobile', 'password', 'sex']);

        try {
            $user = AuthManager::providerSelector($provider)->register($data);
        } catch (AuthExceptions $e) {
            return JsonResponse::unprocessableEntity($e->getMessage());
        }

        return JsonResponse::success(
            'شما با موفقیت ثبت نام شدید.',
            ['token' => $user->getRelation('plainTextToken')]
        );
    }

    public function loginOrRegister(Request $request)
    {
        $validator = LoginOrRegisterValidator::fromRequest($request->all());
        if ($validator->hasErrors()) {
            return JsonResponse::unprocessableEntity($validator->errorsForApi()[0]);
        }
        $input = $validator->get('input');
        $data = $validator->only(['input', 'otp', 'password', 'auth_method']);
        // use key:mobile,email,username for User::new();
        $data[is_valid_mobile($input) ? 'mobile' : (is_valid_email($input) ? 'email' : 'username')] = $input;

        try {
            $user = AuthManager::providerSelector($data['auth_method'])->loginOrRegister($data);
        } catch (AuthExceptions $e) {
            return JsonResponse::unprocessableEntity($e->getMessage());
        }

        return JsonResponse::success(
            'با موفقیت وارد شدید.',
            [
                'token' => $user->getRelation('plainTextToken'),
                'is_user_registered' => $user->getRelation('isUserRegistered'),
            ]
        );
    }

    public function logout(Request $request)
    {
        AuthManager::passwordProvider()->logout();
        $hostReferer = parse_url($request->header('referer'))['host'] ?? false;

        if ($hostReferer && $hostReferer == parse_url(site_url(''))['host']) {
            return JsonResponse::success('خارج شدید.', ['success' => true]);
        }

        $backUrl = $request->cookie('logout_referer');
        if (!$backUrl) {
            $backUrl = setting('client_url');
        }

        return redirect()->to($backUrl);
    }
}
