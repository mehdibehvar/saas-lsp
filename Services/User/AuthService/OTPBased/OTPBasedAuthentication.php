<?php

namespace Services\User\AuthService\OTPBased;

use Illuminate\Http\Request;
use Services\User\AuthService\Authentication;
use Services\User\AuthService\OTPBased\Handlers\Login;
use Services\User\AuthService\OTPBased\Handlers\Registration;
use Services\User\AuthService\OTPBased\Handlers\SendOTP;
use Services\User\AuthService\OTPBased\Handlers\VerifyOTP;
use Services\User\AuthService\TwoFactor;

class OTPBasedAuthentication implements Authentication, TwoFactor
{
    public function login(Request $request)
    {
        return new Login($request);
    }

    public function register(Request $request)
    {
        return new Registration($request);
    }

    public function verifyOtp(Request $request)
    {
        return new VerifyOTP($request);
    }

    public function sendOtp(Request $request)
    {
        return new SendOTP($request);
    }
}
