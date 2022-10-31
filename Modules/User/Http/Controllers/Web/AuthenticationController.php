<?php

namespace Modules\User\Http\Controllers\Web;

use App\Utilities\ResponseFactory;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Support\Carbon;
use Modules\User\Entities\User;
use Modules\User\Http\Requests\Web\Authentication\RegisterRequest;
use Modules\User\Http\Requests\Web\Authentication\SendOTPRequest;
use Modules\User\Http\Requests\Web\Authentication\VerifyOTPRequest;
use Services\Notification\NotificationService;
use Services\User\AuthService\AuthDTO;
use Services\User\UserService;

class AuthenticationController extends Controller
{
    public function __construct(private readonly UserService         $userService,
                                private readonly NotificationService $notificationService)
    {
    }

    public function register(RegisterRequest $request)
    {

    }

    public function verifyOTP(VerifyOTPRequest $request)
    {
        $user = User::findByMobile($request->get('mobile'));

        if ($user->otp_expires_at->lt(Carbon::now())) {
            return ResponseFactory::json('کد احراز هویت منقضی شده است لطفا مجددا تلاس نمایید');
        }

        if ($user->otp != $request->get('otp')) {
            return ResponseFactory::json('کد احراز هویت اشتباه است');
        }

        $user->mobile_verified = true;
        $user->save();

        return ResponseFactory::json('کد احراز هویت درست است');
    }

    public function sendOTP(SendOTPRequest $request)
    {

    }
}
