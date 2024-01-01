<?php

namespace App\Services\AccessVerifier\Verifiers;

use App\Core\General\Services\ResponseFactory\AccessResponse;
use App\Services\AccessVerifier\Contracts\BaseVerifier;
use Illuminate\Http\Request;

class RequestMethodAccessor extends BaseVerifier
{
    public function __construct(private readonly array $exceptions = ['get'])
    {
    }

    public function verify(Request $request): AccessResponse
    {
        if (in_array(strtolower($request->getMethod()), $this->exceptions)) {
            return AccessResponse::allow();
        }

        return $this->next($request);
    }
}
