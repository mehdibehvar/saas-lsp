<?php

namespace App\Core\General\Services\Authentication\Contracts;

use App\Core\General\Services\Authentication\Utilities\Response;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response as StatusCode;

abstract class AuthBasic
{
    abstract public function login(Request $request): Response;

    abstract public function register(Request $request): Response;

    public function logout(): Response
    {
        if (isset($_COOKIE['token'])) {
            unset($_COOKIE['token']);
        }
        if (!Auth::check()) {
            return Response::send('با موفقیت خارج شدید', StatusCode::HTTP_OK);
        }

        Auth::logout();

        return Response::send('با موفقیت خارج شدید', StatusCode::HTTP_OK);
    }
}
