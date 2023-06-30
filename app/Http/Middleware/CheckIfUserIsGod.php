<?php

namespace App\Http\Middleware;

use App\Core\User\Facades\UserService;
use Closure;
use Illuminate\Http\Request;

class CheckIfUserIsGod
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
        if (UserService::user()->email != 'god@loghman.solutions') {
            abort(403);
        }

        return $next($request);
    }
}
