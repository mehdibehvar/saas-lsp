<?php

namespace App\Http\Middleware;

use App\Modules\HR\Shared\Entities\Employee;
use Closure;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cache;

class DashAuthMiddleware
{
    /**
     * Handle an incoming request.
     *
     * @param Request $request
     * @param Closure(Request): (Response|RedirectResponse) $next
     * @return Response|RedirectResponse
     */
    public function handle(Request $request, Closure $next)
    {
        if ($request->hasHeader('Client-Api-Key')) {
            return $next($request);
        }

        if ($this->isInIgnoredRouteList($request->fullUrl())) {
            return $next($request);
        }

        if (!Auth::check()) {
            return redirect(route('auth.login.form'));
        }

        $user = Auth::user();
        $verificationFields = get_verification_fields();
        if (
            (in_array('email', $verificationFields) && !$user->emailVerified()) ||
            (in_array('mobile', $verificationFields) && !$user->mobileVerified())
        ) {
            return redirect()->route('verification.fields.form');
        }

        $isUserAnEmployee = Cache::get("user_{$user->id}_is_employee");
        if (is_null($isUserAnEmployee)) {
            $isUserAnEmployee = Employee::query()
                ->whereHas('position', function (Builder $query) {
                    $query->where('name_en', '!=', 'user');
                })
                ->where('user_id', $user->id)
                ->count();
            Cache::put("user_{$user->id}_is_employee", $isUserAnEmployee, now()->addMinutes(10));
        }

        if (!$isUserAnEmployee && !setting('user_have_access_to_panel')) {
            Cache::delete("user_{$user->id}_is_employee");

            $clientUrl = setting('client_url');
            if (!$clientUrl) {
                abort(403);
            }

            return redirect($clientUrl);
        }

        return $next($request);
    }

    private function isInIgnoredRouteList(string $url): bool
    {
        return in_array($url, [
            url('api/documentation'),
            route('auth.login.form'),
            route('auth.pre.login'),
            route('auth.login'),
            route('auth.logout'),
            route('auth.register'),
            route('auth.loginOrRegister'),
            route('verification.fields.form'),
            route('verification.fields.verify'),
            route('verification.send.code'),
            route('auth.mobile.update'),
            route('auth.email.update'),
            route('auth.reset-password.request'),
            route('auth.reset-password.verify'),
            route('auth.reset-password.form'),
            route('auth.reset-password'),
//            route('auth.redirect'),
//            route('auth.github-redirect'),
//            route('auth.google-redirect'),
//            route('auth.linkedin-redirect'),
        ]);
    }
}
