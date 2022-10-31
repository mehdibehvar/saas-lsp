<?php

namespace Services\User\AuthService\PasswordBased\Handlers;

use Illuminate\Http\Request;
use Services\User\AuthService\Method;

class Registration implements Method
{
    public function __construct(private Request $request)
    {
    }

    public function handle()
    {

    }
}
