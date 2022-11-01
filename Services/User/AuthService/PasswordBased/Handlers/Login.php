<?php

namespace Services\User\AuthService\PasswordBased\Handlers;

use Illuminate\Http\Request;
use Services\User\AuthService\Method;

class Login extends Method
{
    public function __construct(private Request $request)
    {
    }

    public function handle()
    {

    }
}
