<?php

namespace Services\User\AuthService\PasswordBased\Handlers;

use Illuminate\Support\Facades\Auth;
use Services\User\AuthService\Method;
use Services\User\AuthService\Response;
use Symfony\Component\HttpFoundation\Response as StatusCode;

class Logout extends Method
{
    public function handle()
    {
        Auth::logout();

        return new Response('', StatusCode::HTTP_OK, []);
    }

    protected function validateData(): array
    {
        return [];
    }
}
