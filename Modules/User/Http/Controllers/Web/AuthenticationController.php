<?php

namespace Modules\User\Http\Controllers\Web;

use App\Utilities\ResponseFactory;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Modules\User\Enums\AuthenticationMethods;
use Services\Notification\NotificationService;
use Services\User\UserService;

class AuthenticationController extends Controller
{
    private $authentication;
    private $authenticationMethod;

    public function __construct(private readonly UserService         $userService,
                                private readonly NotificationService $notificationService)
    {
        $this->authenticationMethod = AuthenticationMethods::from(config('user.authentication_method'));
        $this->authentication = (new UserService($this->authenticationMethod))->authentication();
    }

    public function register(Request $request)
    {
        $response = $this->authentication->register($request)->handle();

        return ResponseFactory::json($response->getMsg(), $response->getStatusCode());
    }

    public function login(Request $request)
    {
        $response = $this->authentication->login($request)->handle();

        return ResponseFactory::json($response->getMsg(), $response->getStatusCode());
    }

    public function verifyOTP(Request $request)
    {
        $response = $this->authentication->verifyOtp($request)->handle();

        return ResponseFactory::json($response->getMsg(), $response->getStatusCode());
    }

    public function sendOTP(Request $request)
    {
        $response = $this->authentication->sendOtp($request)->handle();

        return ResponseFactory::json($response->getMsg(), $response->getStatusCode());
    }
}
