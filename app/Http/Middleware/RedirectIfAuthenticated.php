<?php

namespace App\Http\Middleware;

use App\Core\General\Services\Authentication\Contracts\AuthBasic;
use App\Modules\HR\Shared\Entities\Employee;
use App\Providers\RouteServiceProvider;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cache;
use Laravel\Sanctum\PersonalAccessToken;

class RedirectIfAuthenticated
{
    /**
     * Handle an incoming request.
     *
     * @param \Illuminate\Http\Request $request
     * @param \Closure(\Illuminate\Http\Request): (\Illuminate\Http\Response|\Illuminate\Http\RedirectResponse) $next
     * @param string|null ...$guards
     * @return \Illuminate\Http\Response|\Illuminate\Http\RedirectResponse
     */
    public function handle(Request $request, Closure $next, ...$guards)
    {
        $guards = empty($guards) ? [null] : $guards;

        foreach ($guards as $guard) {
            if (Auth::guard($guard)->check()) {
                return redirect(RouteServiceProvider::HOME);
            }
        }
        setcookie(AuthBasic::AuthTokenCookieName, '', time() - 3600, '/', ($domain = get_cookie_domain()), (bool) $domain);

//        if (isset($_COOKIE['token'])) {
//            if (PersonalAccessToken::findToken($_COOKIE['token'])?->tokenable) {
//                return redirect(RouteServiceProvider::HOME);
//            }
//        }

        return $next($request);
    }
}
