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
        dd($this->authentication->register($request)->handle());
    }


    public function login(Request $request)
    {
        dd($this->authentication->verifyOtp($request)->handle());
    }

    public function verifyOTP(Request $request)
    {
        dd($this->authentication->verifyOtp($request)->handle());
    }

    public function sendOTP(Request $request)
    {
        dd($this->authentication->sendOtp($request)->handle());
    }
}
