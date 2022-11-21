<?php

namespace Core\User\AuthService;

use Core\User\AuthService\Contracts\AuthBasic;
use Core\User\AuthService\Contracts\WithOtp;
use Core\User\AuthService\Utilities\Response;
use Core\User\Enums\AuthType;
use Illuminate\Http\Request;

class AuthService extends AuthBasic implements WithOtp
{
    public function __construct(private AuthType $authType)
    {
    }

    public function login(Request $request): Response
    {
        return (new ($this->authType->toClass()))->login($request);
    }

    public function register(Request $request): Response
    {
        return (new ($this->authType->toClass()))->register($request);
    }

    public function logout(): Response
    {
        return (new ($this->authType->toClass()))->logout();
    }

    public function send(Request $request): Response
    {
        return (new ($this->authType->toClass()))->send($request);
    }

    public function verify(Request $request): Response
    {
        return (new ($this->authType->toClass()))->verify($request);
    }
}
