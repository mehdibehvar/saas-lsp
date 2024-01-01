<?php

namespace App\Services\AccessVerifier\Contracts;

use App\Core\General\Services\ResponseFactory\AccessResponse;
use Illuminate\Http\Request;

abstract class BaseVerifier implements Verifier
{
    protected Verifier $nextVerifier;

    public function setNext(Verifier $verifier): self
    {
        $this->nextVerifier = $verifier;

        return $verifier;
    }

    protected function next(Request $request): AccessResponse
    {
        if (isset($this->nextVerifier)) {
            return $this->nextVerifier->verify($request);
        }

        return AccessResponse::allow();
    }

    protected function isRequestIn(Request $request, array $routeList, array $urlList = []): bool
    {
        return $request->routeIs($routeList) || in_array($request->url(), $urlList);
    }
}
