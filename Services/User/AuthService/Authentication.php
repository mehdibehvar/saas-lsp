<?php

namespace Services\User\AuthService;

use Illuminate\Http\Request;
use Modules\User\Entities\User;

interface Authentication
{
    public function login(Request $request);

    public function register(Request $request);
}
