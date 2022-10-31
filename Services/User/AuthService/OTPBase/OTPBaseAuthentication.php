<?php

namespace Services\User\AuthService\OTPBase;

use Illuminate\Http\Request;
use Services\User\AuthService\Authentication;
use Services\User\AuthService\OTPBase\Handlers\Login;
use Services\User\AuthService\OTPBase\Handlers\Registration;
use Services\User\AuthService\OTPBase\Handlers\SendOTP;
use Services\User\AuthService\OTPBase\Handlers\VerifyOTP;
use Services\User\AuthService\TwoFactor;

class OTPBaseAuthentication implements Authentication, TwoFactor
{

    public function login(Request $request)
    {
        return new Login();
    }

    public function register(Request $request)
    {
        return new Registration();
    }

    public function verifyOtp(Request $request)
    {
        return new VerifyOTP();
    }

    public function sendOtp(Request $request)
    {
        return new SendOTP();
    }
}
