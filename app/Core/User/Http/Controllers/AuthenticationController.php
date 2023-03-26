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
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\Auth;
use Laravel\Socialite\Facades\Socialite;

class AuthenticationController extends Controller
{
    public function __construct(private readonly AuthenticationService $authenticationService)
    {
        $this->authenticationService->setAuthType(AuthType::from(config('user.authentication_method')));
    }

    public function register(Request $request)
    {
        $response = $this->authenticationService->register($request);

        return JsonResponse::json($response->getMsg(), $response->getStatusCode(), $response->getData());
    }

    public function login(Request $request)
    {
        $response = $this->authenticationService->login($request);

        return JsonResponse::json($response->getMsg(), $response->getStatusCode(), $response->getData());
    }

    public function loginForm(Request $request)
    {
//        UserService::loginUsingId(User::first()->id);
        if (config('user.authentication_method') == AuthType::PasswordBased->value) {
            return WebResponse::appView('pages.auth.login-password');
        }
        return WebResponse::appView('pages.auth.login');
    }

    public function logout(Request $request)
    {
        $response = $this->authenticationService->logout();

        return JsonResponse::json($response->getMsg(), $response->getStatusCode(), $response->getData());
    }

    public function verifyForm(Request $request)
    {
        return WebResponse::appView('pages.auth.verify');
    }

    public function verifyOTP(Request $request)
    {
        $response = $this->authenticationService->verify($request);

        return JsonResponse::json($response->getMsg(), $response->getStatusCode(), $response->getData());
    }

    public function sendOTP(Request $request)
    {
        $response = $this->authenticationService->send($request);

        return JsonResponse::json($response->getMsg(), $response->getStatusCode(), $response->getData());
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
