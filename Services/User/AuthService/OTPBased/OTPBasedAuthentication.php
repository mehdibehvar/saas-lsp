<?php

namespace Services\User\AuthService\OTPBased;

use Illuminate\Http\Request;
use Services\Notification\NotificationService;
use Services\User\AuthService\Authentication;
use Services\User\AuthService\Method;
use Services\User\AuthService\OTPBased\Handlers\Login;
use Services\User\AuthService\OTPBased\Handlers\Logout;
use Services\User\AuthService\OTPBased\Handlers\Registration;
use Services\User\AuthService\OTPBased\Handlers\SendOTP;
use Services\User\AuthService\OTPBased\Handlers\VerifyOTP;
use Services\User\AuthService\TwoFactor;

class OTPBasedAuthentication implements Authentication, TwoFactor
{
    public function login(Request $request, NotificationService $notificationService): Method
    {
        return new Login($request, $notificationService);
    }

    public function register(Request $request, NotificationService $notificationService): Method
    {
        return new Registration($request, $notificationService);
    }

    public function verifyOtp(Request $request): Method
    {
        return new VerifyOTP($request);
    }

    public function sendOtp(Request $request, NotificationService $notificationService): Method
    {
        return new SendOTP($request, $notificationService);
    }

    public function logout(): Method
    {
        return new Logout();
    }
}
