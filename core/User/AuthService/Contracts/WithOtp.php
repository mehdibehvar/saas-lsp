<?php

namespace Core\User\AuthService;

use Illuminate\Http\Request;

interface WithOtp
{
    public function send(Request $request): Response;

    public function verify(Request $request): Response;
}
