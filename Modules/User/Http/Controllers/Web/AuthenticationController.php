<?php

namespace Modules\User\Http\Controllers\Web;

use App\Utilities\ResponseFactory;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\Auth;
use Modules\User\Enums\AuthenticationMethods;
use Services\Notification\Notification;
use Services\Notification\NotificationService;
use Services\User\AuthService\Authentication;
use Services\User\UserService;

class AuthenticationController extends Controller
{
    private Authentication $authentication;
    private $authenticationMethod;

    public function __construct(private readonly Notification $notificationService)
    {
        $this->authenticationMethod = AuthenticationMethods::from(config('user.authentication_method'));
        $this->authentication = (new UserService($this->authenticationMethod))->authentication();
    }

    public function register(Request $request)
    {
        $response = $this->authentication->register($request, $this->notificationService)->handle();

        return ResponseFactory::json($response->getMsg(), $response->getStatusCode());
    }

    public function login(Request $request)
    {
        $response = $this->authentication->login($request, $this->notificationService)->handle();

        return ResponseFactory::json($response->getMsg(), $response->getStatusCode());
    }

    public function logout(Request $request)
    {
        $response = $this->authentication->logout()->handle();

        return ResponseFactory::json($response->getMsg(), $response->getStatusCode());
    }

    public function verifyOTP(Request $request)
    {
        $response = $this->authentication->verifyOtp($request)->handle();

        return ResponseFactory::json($response->getMsg(), $response->getStatusCode());
    }

    public function sendOTP(Request $request)
    {
        $response = $this->authentication->sendOtp($request, $this->notificationService)->handle();

        return ResponseFactory::json($response->getMsg(), $response->getStatusCode());
    }
}
