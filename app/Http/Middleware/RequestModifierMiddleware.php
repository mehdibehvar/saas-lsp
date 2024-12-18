<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class RequestModifierMiddleware
{
    // public function __construct(private array $newQueryParams = [])
    // {
        
    // }

    /**
     * Handle an incoming request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure(\Illuminate\Http\Request): (\Illuminate\Http\Response|\Illuminate\Http\RedirectResponse)  $next
     * @return \Illuminate\Http\Response|\Illuminate\Http\RedirectResponse
     */
    public function handle(Request $request, Closure $next, string $data)
    {
        $d = str_replace('|*|', ',', $data);
        $newParams = json_decode($d, true);
        $request->merge($newParams);

        return $next($request);
    }
}
