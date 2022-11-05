<?php

namespace Services\User\AuthService\PasswordBased;

use Illuminate\Http\Request;
use Services\Notification\Notification;
use Services\User\AuthService\Authentication;
use Services\User\AuthService\Method;
use Services\User\AuthService\PasswordBased\Handlers\Login;
use Services\User\AuthService\PasswordBased\Handlers\Logout;
use Services\User\AuthService\PasswordBased\Handlers\Registration;
use Services\User\AuthService\PasswordBased\Handlers\SendOTP;
use Services\User\AuthService\PasswordBased\Handlers\VerifyOTP;
use Services\User\AuthService\TwoFactor;

class PasswordBasedAuthentication implements Authentication, TwoFactor
{
    public function login(Request $request, Notification $notificationService): Method
    {
        return new Login($request, $notificationService);
    }

    public function register(Request $request, Notification $notificationService): Method
    {
        return new Registration($request, $notificationService);
    }

    public function logout(): Method
    {
        return new Logout();
    }

    public function verifyOtp(Request $request): Method
    {
        return new VerifyOTP($request);
    }

    public function sendOtp(Request $request, Notification $notificationService): Method
    {
        return new SendOTP($request, $notificationService);
    }
}
