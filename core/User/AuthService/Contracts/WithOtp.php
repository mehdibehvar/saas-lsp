<?php

namespace Core\User\AuthService\Contracts;

use Core\User\AuthService\Utilities\Response;
use Illuminate\Http\Request;

interface WithOtp
{
    public function send(Request $request): Response;

    public function verify(Request $request): Response;
}
