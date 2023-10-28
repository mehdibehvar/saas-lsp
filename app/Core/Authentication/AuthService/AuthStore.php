<?php

namespace App\Core\Authentication\AuthService;

use Illuminate\Support\Facades\App;
use Laravel\Sanctum\NewAccessToken;
//TODO refactor this
class AuthStore
{
    const AuthTokenName = 'token';
    const UserTokenExpirationTimeForCookie = 43200; // minutes = one month
    const AuthTokenCookieExpirationTime = 43200; // minutes = one month

    public static function userInputExpirationTimeForCookie()
    {
        return now()->addMinutes(self::UserTokenExpirationTimeForCookie)->unix();
    }

    public static function authTokenCookieExpirationTime()
    {
        return now()->addMinutes(self::AuthTokenCookieExpirationTime)->unix();
    }

    public function store(NewAccessToken $token)
    {
        setcookie(static::AuthTokenName, $token->plainTextToken, static::authTokenCookieExpirationTime(), '/', get_cookie_domain(), App::isProduction());
    }

    public function forget()
    {
        remove_shared_cookie(self::AuthTokenName);
    }
}
