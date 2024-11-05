<?php

namespace App\Core\User\Utilities;

use App\Core\General\Utilities\URLTools;
use App\Core\User\Http\Controllers\Authentication\AuthController;
use Illuminate\Support\Facades\Cookie;

class AuthRefererUtility
{
    public static function setReferer(?string $referer): void
    {
        if (!self::isRefererValid($referer)) {
            return;
        }

        Cookie::queue(AuthController::PANEL_AUTH_REFERER, $referer, time() + 3600);
    }

    public static function getBackUrl(): ?string
    {
        $backUrl = Cookie::get(AuthController::PANEL_AUTH_REFERER);
        Cookie::queue(AuthController::PANEL_AUTH_REFERER, null, time() - 3600);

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
}
