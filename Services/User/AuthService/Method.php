<?php

namespace Services\User\AuthService;

use Illuminate\Http\Request;

interface Method
{
    public function handle(Request $request);
}
