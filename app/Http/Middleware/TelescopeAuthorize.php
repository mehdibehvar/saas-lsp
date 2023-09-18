<?php

namespace App\Http\Middleware;

use App\Core\Access\Enums\RoleLevel;
use Illuminate\Http\Request;
use Closure;

class TelescopeAuthorize
{
    public function handle(Request $request, Closure $next)
    {
        if (!has_min_access(RoleLevel::Reader, 'platform')) {
            abort(403);
        }

        return $next($request);
    }
}
