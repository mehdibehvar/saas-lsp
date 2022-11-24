<?php

namespace App\Services\Authentication;

use App\Services\Authentication\Contracts\AuthBasic;
use App\Services\Authentication\Contracts\WithOtp;
use App\Services\Authentication\Enums\AuthType;
use App\Services\Authentication\Utilities\Response;
use Illuminate\Http\Request;

class AuthenticationService extends AuthBasic implements WithOtp
{
    public function __construct(private ?AuthType $authType = null)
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

    public function setAuthType(AuthType $authType): void
    {
        $this->authType = $authType;
    }
}
