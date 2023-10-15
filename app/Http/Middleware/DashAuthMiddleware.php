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

        if ($this->isInIgnoredRouteList($request)) {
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

    private function isInIgnoredRouteList(Request $request): bool
    {
        if (in_array($request->fullUrl(), [url('api/documentation')])) {
            return true;
        }

        return $request->routeIs([
            'payment.redirect',
            'payment.callback',
            'auth.login.form',
            'auth.pre.login',
            'auth.login',
            'auth.logout',
            'auth.register',
            'auth.loginOrRegister',
            'verification.fields.form',
            'verification.fields.verify',
            'verification.send.code',
            'auth.mobile.update',
            'auth.email.update',
            'auth.reset-password.request',
            'auth.reset-password.verify',
            'auth.reset-password.form',
            'auth.reset-password',
        ]);
    }
}
