<?php

namespace App\Http\Middleware;

use App\Core\User\Facades\UserService;
use Closure;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;

class CheckIfUserIsGod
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
        if (!auth()->user()->hasPosition('platform_owner')) {
            abort(403);
        }

        return $next($request);
    }
}
