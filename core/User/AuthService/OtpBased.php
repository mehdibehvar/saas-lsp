<?php

namespace Core\User\AuthService;

use Illuminate\Http\Request;

class OtpBased implements AuthBasic, WithOtp
{

    public function login(Request $request): Response
    {
        // TODO: Implement login() method.
    }

    public function register(Request $request): Response
    {
        // TODO: Implement register() method.
    }

    public function logout(): Response
    {
        // TODO: Implement logout() method.
    }

    public function send(Request $request): Response
    {
        // TODO: Implement send() method.
    }

    public function verify(Request $request): Response
    {
        // TODO: Implement verify() method.
    }
}
