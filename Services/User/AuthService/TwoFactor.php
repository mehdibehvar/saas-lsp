<?php

namespace Services\User\AuthService;

use Illuminate\Http\Request;

interface TwoFactor
{
    public function verifyOtp(Request $request): Method;

    public function sendOtp(Request $request): Method;
}
