<?php

namespace Services\User\AuthService;

use Illuminate\Http\Request;

interface TwoFactor
{
    public function verifyOtp(Request $request);

    public function sendOtp(Request $request);
}
