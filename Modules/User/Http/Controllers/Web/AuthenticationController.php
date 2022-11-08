<?php

namespace Modules\User\Http\Controllers\Web;

use App\Utilities\ResponseFactory;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Laravel\Socialite\Facades\Socialite;
use Modules\User\Enums\AuthenticationMethods;
use Services\Notification\Notification;
use Services\User\AuthService\Authentication;
use Services\User\AuthService\Response;
use Services\User\Exceptions\UserExistsException;
use Services\User\UserService;

class AuthenticationController extends Controller
{
    private Authentication $authentication;
    private $authenticationMethod;

    public function __construct(private readonly Notification $notificationService,
                                private readonly UserService $userService)
    {
        $this->authenticationMethod = AuthenticationMethods::from(config('user.authentication_method'));
        $this->authentication = $this->userService->setAuthenticationMethod($this->authenticationMethod)->authentication();
    }

    public function register(Request $request)
    {
        $response = $this->authentication->register($request, $this->notificationService)->handle();
//        $this->userService->user()->can();
        return ResponseFactory::json($response->getMsg(), $response->getStatusCode(), $response->getData());
    }

    public function login(Request $request)
    {
        $response = $this->authentication->login($request, $this->notificationService)->handle();

        return ResponseFactory::json($response->getMsg(), $response->getStatusCode(), $response->getData());
    }

    public function logout(Request $request)
    {
        $response = $this->authentication->logout()->handle();

        return ResponseFactory::json($response->getMsg(), $response->getStatusCode(), $response->getData());
    }

    public function verifyOTP(Request $request)
    {
        $response = $this->authentication->verifyOtp($request)->handle();

        return ResponseFactory::json($response->getMsg(), $response->getStatusCode(), $response->getData());
    }

    public function sendOTP(Request $request)
    {
        $response = $this->authentication->sendOtp($request, $this->notificationService)->handle();

        return ResponseFactory::json($response->getMsg(), $response->getStatusCode(), $response->getData());
    }

    public function redirect(Request $request)
    {
        return Socialite::driver($request->get('driver'))->redirect();
    }

    public function githubCallback(Request $request)
    {
        $githubUser = Socialite::driver('github')->user();
        $response = $this->handleSocialCallback($request, $githubUser);
        return ResponseFactory::json($response->getMsg(), $response->getStatusCode(), $response->getData());
    }

    public function googleCallback(Request $request)
    {
        $googleUser = Socialite::driver('google')->user();
        $response = $this->handleSocialCallback($request, $googleUser);
        return ResponseFactory::json($response->getMsg(), $response->getStatusCode(), $response->getData());
    }

    public function linkedinCallback(Request $request)
    {
        $linkedinUser = Socialite::driver('linkedin')->user();
        $response = $this->handleSocialCallback($request, $linkedinUser);
        return ResponseFactory::json($response->getMsg(), $response->getStatusCode(), $response->getData());
    }

    private function handleSocialCallback(Request $request, \Laravel\Socialite\Contracts\User $user): Response
    {
        $authentication = $this->userService->setAuthenticationMethod(AuthenticationMethods::SocialBased)->authentication();

        $request->request->add(['email' => $user->getEmail()]);
        $request->request->add(['name' => $user->getName()]);

        try {
            $response = $authentication->register($request, $this->notificationService)->handle();
        } catch (UserExistsException $exception) {
            $response = $authentication->login($request, $this->notificationService)->handle();
        }

        return $response;
    }
}
