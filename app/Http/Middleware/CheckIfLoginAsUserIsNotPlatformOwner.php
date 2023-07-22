<?php

namespace App\Http\Middleware;

use App\Core\User\Entities\User;
use Illuminate\Http\Request;
use Closure;

class CheckIfLoginAsUserIsNotPlatformOwner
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
        $userId = substr($request->getRequestUri(), strpos($request->getRequestUri(), "=") + 1);
        if (!is_numeric($userId)) {
            return $next($request);
        }

        $user = User::find($userId);
        if (is_null($user)) {
            return $next($request);
        }

        if (user_has_position('platform_owner', $user)) {
            abort(403);
        }

        return $next($request);
    }
}
