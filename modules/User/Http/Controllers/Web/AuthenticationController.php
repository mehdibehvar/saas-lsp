<?php

namespace Modules\User\Http\Controllers\Web;

use App\Utilities\ResponseFactory;
use Core\User\AuthService\AuthService;
use Core\User\AuthService\Utilities\Response;
use Core\User\Enums\AuthType;
use Core\User\Exceptions\UserApplicationException;
use Core\User\UserService;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Laravel\Socialite\Facades\Socialite;

class AuthenticationController extends Controller
{
    private AuthService $authentication;
    private AuthType $authenticationMethod;

    public function __construct(private readonly UserService $userService)
    {
        $this->authenticationMethod = AuthType::from(config('user.authentication_method'));
        $this->authentication = $this->userService->setAuthenticationMethod($this->authenticationMethod)->authentication();
    }

    public function register(Request $request)
    {
        dd('asdjaskd');
        $response = $this->authentication->register($request);

        return ResponseFactory::json($response->getMsg(), $response->getStatusCode(), $response->getData());
    }

    public function login(Request $request)
    {
        $response = $this->authentication->login($request);

        return ResponseFactory::json($response->getMsg(), $response->getStatusCode(), $response->getData());
    }

    public function logout(Request $request)
    {
        $response = $this->authentication->logout();

        return ResponseFactory::json($response->getMsg(), $response->getStatusCode(), $response->getData());
    }

    public function verifyOTP(Request $request)
    {
        $response = $this->authentication->verify($request);

        return ResponseFactory::json($response->getMsg(), $response->getStatusCode(), $response->getData());
    }

    public function sendOTP(Request $request)
    {
        $response = $this->authentication->send($request);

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
        $authentication = $this->userService->setAuthenticationMethod(AuthType::SocialBased)->authentication();

        $request->request->add([
            'email' => $user->getEmail(),
            'name' => $user->getName(),
        ]);

        try {
            $response = $authentication->register($request);
        } catch (UserApplicationException $exception) {
            $response = $authentication->login($request);
        }

        return $response;
    }
}
