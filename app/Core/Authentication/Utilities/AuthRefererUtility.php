<?php

namespace App\Core\Authentication\Utilities;

use App\Core\Authentication\Http\Controllers\AuthController;
use App\Core\General\Utilities\URLTools;
use Illuminate\Support\Facades\Cookie;

class AuthRefererUtility
{
    public static function setReferer(?string $referer): void
    {
        if (!self::isRefererValid($referer) || self::areThereCookie()) {
            return;
        }

        Cookie::queue(AuthController::panelAuthReferer, $referer, time() + 3600);
    }

    public static function getBackUrl(): ?string
    {
        $backUrl = Cookie::get(AuthController::panelAuthReferer);
        Cookie::queue(AuthController::panelAuthReferer, null, time() - 3600);

        return $backUrl;
    }

    public static function isRefererValid(?string $referer): bool
    {
        return !is_null($referer) &&
            (URLTools::isClientUrl($referer) || !URLTools::isExternal($referer)) &&
            route('auth.pre.login') != $referer &&
            route('auth.login') != $referer &&
            route('auth.register') != $referer &&
            route('auth.logout') != $referer;
    }

    public static function areThereCookie(): bool
    {
        return Cookie::has(AuthController::panelAuthReferer);
    }
}
