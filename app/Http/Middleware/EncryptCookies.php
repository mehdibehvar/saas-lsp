<?php

namespace App\Http\Middleware;

use Illuminate\Cookie\Middleware\EncryptCookies as Middleware;

class EncryptCookies extends Middleware
{
    /**
     * The names of the cookies that should not be encrypted.
     *
     * @var array<int, string>
     */
    protected $except = [
        'themeMode',
        'token',
        'payment_back_url',
        'logout_referer',
        'panel_auth_referer',
        'utm_log_data',
    ];
}
