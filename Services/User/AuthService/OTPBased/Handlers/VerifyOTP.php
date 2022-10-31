<?php

namespace Services\User\AuthService\OTPBased\Handlers;

use Illuminate\Http\Request;
use Services\User\AuthService\Method;

class VerifyOTP implements Method
{
    public function __construct(private Request $request)
    {
    }

    public function handle()
    {

    }
}
