<?php

namespace Modules\User\Http\Controllers\Web;

use App\Utilities\ResponseFactory;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Modules\User\Enums\AuthenticationMethods;
use Modules\User\Http\Requests\Web\Authentication\RegisterRequest;
use Modules\User\Http\Requests\Web\Authentication\SendOTPRequest;
use Modules\User\Http\Requests\Web\Authentication\VerifyOTPRequest;
use Services\Notification\NotificationService;
use Services\User\UserService;

class AuthenticationController extends Controller
{
    private $authentication;

    public function __construct(private readonly UserService         $userService,
                                private readonly NotificationService $notificationService)
    {
        $this->authentication = (new UserService(AuthenticationMethods::OtpBase))->authentication();
    }

    public function register(RegisterRequest $request)
    {

    }

    public function verifyOTP(VerifyOTPRequest $request)
    {

    }

    public function sendOTP(SendOTPRequest $request)
    {

    }
}
