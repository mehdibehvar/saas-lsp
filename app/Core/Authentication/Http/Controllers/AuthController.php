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
use Illuminate\Support\Facades\Cookie;

class AuthController
{
    public const panelAuthReferer = 'panel_auth_referer';
    public const panelLogoutReferer = 'logout_referer';

    public function screen(Request $request)
    {
        $this->setReferer($request);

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

        return JsonResponse::success(
            'با موفقیت وارد شدید.',
            ['token' => $user->getRelation('plainTextToken'), 'backUrl' => $this->getBackUrl($request)]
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

        return JsonResponse::success(
            'شما با موفقیت ثبت نام شدید.',
            ['token' => $user->getRelation('plainTextToken'), 'backUrl' => $this->getBackUrl($request)]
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
                'backUrl' => $this->getBackUrl($request),
                'token' => $user->getRelation('plainTextToken'),
                'is_user_registered' => $user->getRelation('isUserRegistered'),
            ]
        );
    }

    public function logout(Request $request, AuthStore $authStore)
    {
        $referer = $request->header('referer');
        $backUrl = $request->cookie(self::panelLogoutReferer)
            ?? (setting('client_url') ?? $referer);
        remove_shared_cookie(self::panelLogoutReferer);

        if (UserService::userId()) {
            AuthManager::passwordProvider()->logout();
        } else {
            $authStore->forget();
        }

        if ($this->isOnLocalhost($referer)) {
            return JsonResponse::success('خارج شدید.', ['success' => true, 'backUrl' => $backUrl]);
        }

        return redirect()->to($backUrl);
    }

    /**
     * @param Request $request
     * @return void
     */
    private function setReferer(Request $request): void
    {
        $referer = $request->header('referer');

        if (!$request->hasCookie(self::panelAuthReferer) && $this->isOnLocalhost($referer)) {
            Cookie::queue(self::panelAuthReferer, $referer, time() + 3600);
        }
    }

    private function isOnLocalhost(?string $url): bool
    {
        if (is_null($url)) {
            return true;
        }

        $currentHost = parse_url(site_url(''))['host'] ?? null;
        $hostReferer = parse_url($url)['host'] ?? null;

        return $currentHost == $hostReferer;
    }

    private function getBackUrl(Request $request): string|null
    {
        $backUrl = $request->cookie(self::panelAuthReferer);
        Cookie::queue(self::panelAuthReferer, null, time() - 3600);

        return $backUrl;
    }
}
