<?php

namespace App\Services\Authentication\Contracts;

use App\Services\Authentication\Utilities\Response;
use Illuminate\Http\Request;

interface WithOtp
{
    public function send(Request $request): Response;

    public function verify(Request $request): Response;
}
