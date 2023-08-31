<?php

namespace App\Core\Authentication\Http\Controllers;

use App\Core\Authentication\Exceptions\AuthExceptions;
use App\Core\Authentication\Service\AuthManager;
use App\Core\Authentication\Validators\LoginValidator;
use App\Core\Authentication\Validators\RegisterValidator;
use App\Core\General\Services\ResponseFactory\JsonResponse;
use Illuminate\Http\Request;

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
            AuthManager::providerSelector($provider)->login($data);
        } catch (AuthExceptions $e) {
            return JsonResponse::unprocessableEntity($e->getMessage());
        }

        return JsonResponse::success('با موفقیت وارد شدید.');
    }

    public function register(Request $request)
    {
        $validator = RegisterValidator::fromRequest($request->all());
        if ($validator->hasErrors()) {
            return JsonResponse::unprocessableEntity($validator->errorsForApi()[0]);
        }
        $provider = $validator->get('auth_method');
        $data = $validator->only(['display_name', 'national_code', 'username', 'email', 'mobile', 'password', 'sex']);

        try {
            AuthManager::providerSelector($provider)->register($data);
        } catch (AuthExceptions $e) {
            return JsonResponse::unprocessableEntity($e->getMessage());
        }

        return JsonResponse::success('شما با موفقیت ثبت نام شدید.', ['backUrl' => url('')]);
    }

    public function logout()
    {
        AuthManager::defaultProvider()->logout();

        return JsonResponse::success('خارج شدید.', ['success' => true]);
    }
}
