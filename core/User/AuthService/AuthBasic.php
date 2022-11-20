<?php

namespace Core\User\AuthService;


use Illuminate\Http\Request;

interface AuthBasic
{
    public function login(Request $request): Response;

    public function register(Request $request): Response;

    public function logout(): Response;
}
