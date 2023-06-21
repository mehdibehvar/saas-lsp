<?php

namespace App\Http\Middleware;

use App\Core\User\Entities\User;
use App\Modules\HR\Shared\Entities\Employee;
use Closure;
use Illuminate\Http\Request;

class IsAEmployeeMiddleware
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
        //TODO: check if status is hired, test
        if ($request->has('mobile_email')) {
            $user = User::orWhere('mobile', $request->get('mobile_email'))
                ->orWhere('email', $request->get('mobile_email'))
                ->first();

            if ($user) {
                if (!Employee::where('user_id', $user->id)->first()) {
                    return redirect()->route('auth.login.form')->with(['failed' => 'باید عوضی از کارمندان سازمان باشید']);
                }
            }
        }
        return $next($request);
    }
}
