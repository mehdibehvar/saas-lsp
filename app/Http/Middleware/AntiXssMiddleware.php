<?php

namespace App\Http\Middleware;

use App\Core\User\Entities\User;
use App\Core\User\Facades\UserService;
use App\Modules\HR\Shared\Entities\Employee;
use Closure;
use Illuminate\Http\Request;

class AntiXssMiddleware
{
    /**
     * Handle an incoming request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure(\Illuminate\Http\Request): (\Illuminate\Http\Response|\Illuminate\Http\RedirectResponse)  $next
     * @return \Illuminate\Http\Response|\Illuminate\Http\RedirectResponse
     */
    public function handle(Request $request, Closure $next)
    {
        $user = UserService::user();
        if (!$user || $this->shouldUseAntiXss($user)) {
            $request = $this->antiXssRequest($request);
        }

        return $next($request);
    }

    private function shouldUseAntiXss(User $user): bool
    {
        // TODO all this roles should be enum or group by parent category role
        $hasAccess = $user->hasPosition([
            'user',
            'employee'
        ]);

        // Position id never can be null

//        if (!$hasAccess) {
//            return Employee::query()
//                ->where('user_id', $user->id)
//                ->whereNull('position_id')
//                ->exists();
//        }

        return $hasAccess;
    }

    private function antiXssRequest(Request $request): Request
    {
        $input = $request->all();
        array_walk_recursive($input, function (&$input) {
            $input = html_anti_xss_recursive($input);
        });
        $request->merge($input);

        return $request;
    }
}
