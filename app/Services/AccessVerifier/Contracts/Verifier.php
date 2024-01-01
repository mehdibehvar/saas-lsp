<?php

namespace App\Services\AccessVerifier\Contracts;

use App\Core\General\Services\ResponseFactory\AccessResponse;
use Illuminate\Http\Request;

interface Verifier
{
    public function verify(Request $request): AccessResponse;

    public function setNext(self $verifier): self;
}
