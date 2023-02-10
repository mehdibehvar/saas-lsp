<?php

namespace App\Core\General\Services\Authentication\Contracts;

use App\Core\General\Services\Authentication\Utilities\Response;
use Illuminate\Http\Request;

interface WithOtp
{
    public function send(Request $request): Response;

    public function verify(Request $request): Response;
}
