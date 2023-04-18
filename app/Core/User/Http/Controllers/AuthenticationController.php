<?php

namespace App\Core\User\Http\Controllers;

use App\Core\General\Services\ResponseFactory\WebResponse;
use App\Core\User\Facades\UserService;
use App\Core\General\Services\Authentication\AuthenticationService;
use App\Core\General\Services\Authentication\Enums\AuthType;
use App\Core\General\Services\Authentication\Exceptions\Business\UserApplicationException;
use App\Core\General\Services\Authentication\Utilities\Response;
use App\Core\General\Services\ResponseFactory\JsonResponse;
use App\Core\User\Entities\User;
use App\Core\User\Validators\AuthenticationMethodValidator;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cache;
use Laravel\Socialite\Facades\Socialite;

class AuthenticationController extends Controller
{
    public function __construct(private readonly AuthenticationService $authenticationService)
    {
//        $this->authenticationService->setAuthType(AuthType::from(config('user.authentication_method')));
    }

    public function register(Request $request)
    {
        $authMethodValidator = AuthenticationMethodValidator::fromRequest($request->all());
        if ($authMethodValidator->hasErrors() or $authMethodValidator->hasCustomError()) {
            return JsonResponse::json($authMethodValidator->errorsForApi()[0], 402);
        }

        $this->authenticationService->setAuthType($authMethodValidator->getAuthMethod());

        $response = $this->authenticationService->register($request);

        return JsonResponse::json($response->getMsg(), $response->getStatusCode(), $response->getData());
    }

    public function login(Request $request)
    {
        $authMethodValidator = AuthenticationMethodValidator::fromRequest($request->all());
        if ($authMethodValidator->hasErrors() or $authMethodValidator->hasCustomError()) {
            return JsonResponse::json($authMethodValidator->errorsForApi()[0], 402);
        }

        $this->authenticationService->setAuthType($authMethodValidator->getAuthMethod());

        $response = $this->authenticationService->login($request);

        return JsonResponse::json($response->getMsg(), $response->getStatusCode(), $response->getData());
    }

    public function loginForm(Request $request)
    {
//        $this->authenticationService->setAuthType(AuthType::PasswordBased);

//        if ($request->get('auth_method') == AuthType::PasswordBased->value) {
        return WebResponse::appView('pages.auth.login-password');
//        }
//        return WebResponse::appView('pages.auth.login');
    }

    public function logout(Request $request)
    {
        /*$authMethodValidator = AuthenticationMethodValidator::fromRequest($request->all());
        if ($authMethodValidator->hasErrors() or $authMethodValidator->hasCustomError()) {
            return JsonResponse::json($authMethodValidator->errorsForApi()[0], 402);
        }

        $this->authenticationService->setAuthType($authMethodValidator->getAuthMethod());

        $response = $this->authenticationService->logout();*/

        current_user()?->tokens()->delete();
        if (isset($_COOKIE['token'])) {
            Cache::forget('current_user_' . $_COOKIE['token']);
            Cache::forget('is_employee_' . $_COOKIE['token']);
            unset($_COOKIE['token']);
        }

        return JsonResponse::json('در حال خروج', 200, []);
    }

    public function verifyForm(Request $request)
    {
        $authMethodValidator = AuthenticationMethodValidator::fromRequest($request->all());
        if ($authMethodValidator->hasErrors() or $authMethodValidator->hasCustomError()) {
            return JsonResponse::json($authMethodValidator->errorsForApi()[0], 402);
        }

        $this->authenticationService->setAuthType($authMethodValidator->getAuthMethod());

        return WebResponse::appView('pages.auth.verify');
    }

    public function verifyOTP(Request $request)
    {
        $authMethodValidator = AuthenticationMethodValidator::fromRequest($request->all());
        if ($authMethodValidator->hasErrors() or $authMethodValidator->hasCustomError()) {
            return JsonResponse::json($authMethodValidator->errorsForApi()[0], 402);
        }

        $this->authenticationService->setAuthType($authMethodValidator->getAuthMethod());

        $response = $this->authenticationService->verify($request);

        return JsonResponse::json($response->getMsg(), $response->getStatusCode(), $response->getData());
    }

    public function sendOTP(Request $request)
    {
        $authMethodValidator = AuthenticationMethodValidator::fromRequest($request->all());
        if ($authMethodValidator->hasErrors() or $authMethodValidator->hasCustomError()) {
            return JsonResponse::json($authMethodValidator->errorsForApi()[0], 402);
        }

        $this->authenticationService->setAuthType($authMethodValidator->getAuthMethod());

        $response = $this->authenticationService->send($request);

        return JsonResponse::json($response->getMsg(), $response->getStatusCode(), $response->getData());
    }

    public function getAuthMethod(Request $request)
    {
        return JsonResponse::success('', AuthType::cases());
    }

    public function redirect(Request $request)
    {
        return Socialite::driver($request->get('driver'))->redirect();
    }

    public function githubCallback(Request $request)
    {
        $githubUser = Socialite::driver('github')->user();
        $response = $this->handleSocialCallback($request, $githubUser);
        return JsonResponse::json($response->getMsg(), $response->getStatusCode(), $response->getData());
    }

    public function googleCallback(Request $request)
    {
        $googleUser = Socialite::driver('google')->user();
        $response = $this->handleSocialCallback($request, $googleUser);
        return JsonResponse::json($response->getMsg(), $response->getStatusCode(), $response->getData());
    }

    public function linkedinCallback(Request $request)
    {
        $linkedinUser = Socialite::driver('linkedin')->user();
        $response = $this->handleSocialCallback($request, $linkedinUser);
        return JsonResponse::json($response->getMsg(), $response->getStatusCode(), $response->getData());
    }

    private function handleSocialCallback(Request $request, \Laravel\Socialite\Contracts\User $user): Response
    {
        $this->authenticationService->setAuthType(AuthType::SocialBased);

        $request->request->add([
            'email' => $user->getEmail(),
            'name' => $user->getName(),
        ]);

        try {
            $response = $this->authenticationService->register($request);
        } catch (UserApplicationException $exception) {
            $response = $this->authenticationService->login($request);
        }

        return $response;
    }
}
