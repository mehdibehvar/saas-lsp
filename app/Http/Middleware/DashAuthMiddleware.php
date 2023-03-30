<?php

namespace App\Http\Middleware;

use App\Modules\HR\Shared\Entities\Employee;
use Closure;
use Illuminate\Http\Request;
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

        //TODO: Replace it with current_user in request object
        if (isset($_COOKIE['token'])) {
            $user = PersonalAccessToken::findToken($_COOKIE['token'])?->tokenable;
            if (!$user) {
                return redirect(route('auth.login.form'));
            } else {
                if (!Employee::where('user_id', $user->id)->first()) {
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
