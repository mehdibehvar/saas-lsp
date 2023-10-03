<?php

namespace App\Core\Authentication\Http\Controllers;

use App\Core\Authentication\Exceptions\AuthExceptions;
use App\Core\Authentication\Service\AuthManager;
use App\Core\Authentication\Service\AuthStore;
use App\Core\Authentication\Validators\InputValidator;
use App\Core\Authentication\Validators\LoginOrRegisterValidator;
use App\Core\Authentication\Validators\LoginValidator;
use App\Core\Authentication\Validators\RegisterValidator;
use App\Core\General\Services\ResponseFactory\JsonResponse;
use App\Core\General\Services\ResponseFactory\WebResponse;
use App\Core\User\Facades\UserService;
use App\Core\User\Services\Avatar\Avatar;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\App;

class AuthController
{
    public function screen(Request $request)
    {
        if (!$request->hasCookie('auth_referer')) {
            setcookie('auth_referer', $request->header('referer'), time() + 3600, '/', get_cookie_domain(), App::isProduction());
        }

        return WebResponse::view('pages.auth.index');
    }

    public function preLogin(Request $request)
    {
        $validator = InputValidator::fromRequest($request->all());
        if ($validator->hasErrors()) {
            return JsonResponse::unprocessableEntity($validator->errorsForApi()[0]);
        }

        return JsonResponse::success('');
    }

    public function login(Request $request, Avatar $avatar)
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
        $avatar->setAfterResponse($user);

        $backUrl = $request->cookie('auth_referer');
        remove_shared_cookie('auth_referer');

        return JsonResponse::success(
            'با موفقیت وارد شدید.',
            ['token' => $user->getRelation('plainTextToken'), 'backUrl' => $backUrl]
        );
    }

    public function register(Request $request)
    {
        // If this condition isn't checked, in case the mobile value is null, it will be changed to an empty string value.
        if ($request->has('mobile')) {
            $request->merge([
                'mobile' => str_replace('+98', '0', $request->get('mobile'))
            ]);
        }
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

        remove_shared_cookie('auth_referer');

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

        $backUrl = $request->cookie('auth_referer');
        remove_shared_cookie('auth_referer');

        return JsonResponse::success(
            'با موفقیت وارد شدید.',
            [
                'backUrl' => $backUrl,
                'token' => $user->getRelation('plainTextToken'),
                'is_user_registered' => $user->getRelation('isUserRegistered'),
            ]
        );
    }

    public function logout(Request $request)
    {
        $backUrl = $request->cookie('logout_referer')
            ?? (setting('client_url') ?? $request->header('referer'));
        remove_shared_cookie('logout_referer');

        if (UserService::userId()) {
            AuthManager::passwordProvider()->logout();
        }else {
            \app(AuthStore::class)->forget();
        }

        $hostReferer = parse_url($request->header('referer'))['host'] ?? false;
        if ($hostReferer && $hostReferer == parse_url(site_url(''))['host']) {
            return JsonResponse::success('خارج شدید.', ['success' => true, 'backUrl' => $backUrl]);
        }

        return redirect()->to($backUrl);
    }
}
