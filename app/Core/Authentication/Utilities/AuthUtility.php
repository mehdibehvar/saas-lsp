<?php

namespace App\Core\Authentication\Utilities;

use App\Core\Authentication\Http\Controllers\AuthController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cookie;

class AuthUtility
{
    /**
     * @param Request $request
     * @return void
     */
    public static function setReferer(Request $request): void
    {
        $referer = $request->header('referer');

        if (!$request->hasCookie(AuthController::panelAuthReferer) && !self::isExternal($referer)) {
            Cookie::queue(AuthController::panelAuthReferer, $referer, time() + 3600);
        }
    }

    public static function isExternal(?string $url): bool
    {
        if (is_null($url)) {
            return true;
        }

        $currentHost = parse_url(site_url(''))['host'] ?? null;
        $hostReferer = parse_url($url)['host'] ?? null;

        return $currentHost != $hostReferer;
    }

    public static function getBackUrl(Request $request): string|null
    {
        $backUrl = $request->cookie(AuthController::panelAuthReferer);
        if ($request->filled('callback_url')) {
            $callbackHost = parse_url($request->callback_url, PHP_URL_HOST);
            $currentHost = parse_url($request->url(), PHP_URL_HOST);
            $backUrl = $callbackHost === $currentHost ? $request->callback_url : $backUrl;
        }
        Cookie::queue(AuthController::panelAuthReferer, null, time() - 3600);

        return $backUrl;
    }
}
