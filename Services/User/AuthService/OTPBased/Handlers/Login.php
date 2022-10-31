<?php

namespace Services\User\AuthService\OTPBased\Handlers;

use Illuminate\Http\Request;
use Services\User\AuthService\Authentication;
use Services\User\AuthService\Method;
use Services\User\AuthService\OTPBased\Common;

class Login implements Method
{
    public function __construct(private Request $request)
    {
    }

    public function handle()
    {

    }
}
