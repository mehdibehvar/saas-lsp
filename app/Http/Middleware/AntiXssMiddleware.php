<?php

declare(strict_types = 1);

/*
 * This file is part of the LSP API and Panels projects
 *
 * Copyright (c) >= 2023 LSP
 *
 * file that was distributed with this source code.
 *
 * Feel free to edit as you please, and have fun.
 * Please follow OOP, SOLID and linux philosophy in development and becarefull about anti-patterns
 *
 * @CTO Mehrdad Dadkhah <dadkhah.ir@gmail.com>
 */

namespace App\Http\Middleware;

use App\Core\User\Entities\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Auth;

class AntiXssMiddleware
{
    private array $except = [
        'password',
        'password_confirmation',
        'repeat_password',
    ];

    /**
     * Handle an incoming request.
     *
     * @param \Closure(\Illuminate\Http\Request): (\Illuminate\Http\RedirectResponse|\Illuminate\Http\Response) $next
     *
     * @return RedirectResponse|Response
     */
    public function handle(Request $request, \Closure $next)
    {
        $user = Auth::user();
        if (!$user || $this->shouldUseAntiXss($user)) {
            $request = $this->antiXssRequest($request);
        }

        return $next($request);
    }

    private function shouldUseAntiXss(User $user): bool
    {
        // TODO all this roles should be enum or group by parent category role
        return $user->hasPosition([
            'user',
            'employee',
        ]);

        // Position id never can be null

        //        if (!$hasAccess) {
        //            return Employee::query()
        //                ->where('user_id', $user->id)
        //                ->whereNull('position_id')
        //                ->exists();
        //        }
    }

    private function antiXssRequest(Request $request): Request
    {
        $input = $request->all();
        array_walk_recursive($input, function (&$input, $key): void {
            if (!\in_array($key, $this->except, true)) {
                $input = html_anti_xss_recursive($input);
            }
        });
        $request->merge($input);

        return $request;
    }
}
