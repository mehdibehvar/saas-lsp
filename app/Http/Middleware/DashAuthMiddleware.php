<?php

namespace App\Http\Middleware;

use App\Modules\HR\Shared\Entities\Employee;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Redis;
use Laravel\Sanctum\PersonalAccessToken;

class DashAuthMiddleware
{
    /**
     * Handle an incoming request.
     *
     * @param \Illuminate\Http\Request $request
     * @param \Closure(\Illuminate\Http\Request): (\Illuminate\Http\Response|\Illuminate\Http\RedirectResponse) $next
     * @return \Illuminate\Http\Response|\Illuminate\Http\RedirectResponse
     */
    public function handle(Request $request, Closure $next)
    {
        if ($request->hasHeader('Client-Api-Key')) {
            return $next($request);
        }

        if ($this->isInIgnoredRouteList($request->fullUrl())) {
            return $next($request);
        }

        if (isset($_COOKIE['token'])) {
            $user = Cache::get('current_user_' . $_COOKIE['token']);
            if (!$user) {
                $user = PersonalAccessToken::findToken($_COOKIE['token'])?->tokenable;
                if (!$user) {
                    return redirect(route('auth.login.form'));
                }

                Cache::put('current_user_' . $_COOKIE['token'], $user, now()->addMinutes(10));
                Cache::put('is_employee_' . $_COOKIE['token'], Employee::where('user_id', $user->id)->count(), now()->addMinutes(10));
            }
            if (!$user) {
                return redirect(route('auth.login.form'));
            } else {
                if (!Cache::get('is_employee_' . $_COOKIE['token'])) {
                    Cache::put('is_employee_' . $_COOKIE['token'], Employee::where('user_id', $user->id)->count(), now()->addMinutes(10));
                }

                if (!Cache::get('is_employee_' . $_COOKIE['token'])) {
                    return redirect()->route('auth.login.form')->with(['failed' => 'باید عضوی از کارمندان سازمان باشید']);
                }
            }
        } else {
            return redirect(route('auth.login.form'));
        }

        return $next($request);
    }

    private function isInIgnoredRouteList(string $url): bool
    {
        return in_array($url, [
            url('api/documentation'),
            route('auth.login.form'),
            route('auth.login'),
            route('auth.register'),
            route('auth.verify-form'),
            route('auth.verify-otp'),
            route('auth.send-otp'),
            route('auth.redirect'),
            route('auth.github-redirect'),
            route('auth.google-redirect'),
            route('auth.linkedin-redirect'),
        ]);
    }
}
