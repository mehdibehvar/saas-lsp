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

use App\Core\Access\Enums\PermissionType;
use App\Core\User\Entities\User;
use App\Exceptions\AdminAccessDeniedException;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;
use Symfony\Component\HttpKernel\Exception\AccessDeniedHttpException;

class AdminAccessMiddleware
{
    /**
     * @throws AdminAccessDeniedException
     */
    public function handle(Request $request, \Closure $next)
    {
        if ($this->isAdminRoute($request)) {
            $this->ensureUserIsAuthenticated();
            $this->validateAdminAccess($request);
        }

        return $next($request);
    }

    private function ensureUserIsAuthenticated(): void
    {
        if (!Auth::user()) {
            throw new AccessDeniedHttpException('Unauthenticated.');
        }
    }

    private function isAdminRoute(Request $request): bool
    {
        $routeName = $request->route()?->getName();

        return $routeName
            && Str::containsAll($routeName, ['.admin.', '.v3.']);
    }

    private function validateAdminAccess(Request $request): void
    {
        $user               = Auth::user();
        $module             = $this->extractModuleFromUri($request);
        $requiredPermission = $this->getRequiredPermission($request->method());

        if (!$this->hasAdminAccess($user, $module, $requiredPermission)) {
            throw new AdminAccessDeniedException();
        }
    }

    private function hasAdminAccess(User $user, string $module, PermissionType $requiredPermission): bool
    {
        return $user->hasPosition('employee') || has_access($requiredPermission->value, $module);
    }

    private function getRequiredPermission(string $method): PermissionType
    {
        $methodAccessMap = config('admin_access_control');

        if (!isset($methodAccessMap[$method])) {
            throw new \InvalidArgumentException(
                "Access level not defined for method: {$method}"
            );
        }

        return $methodAccessMap[$method];
    }

    private function extractModuleFromUri(Request $request): string
    {
        $parts = $this->parseRequestUri($request->getRequestUri());

        if (!isset($parts[3])) {
            throw new \InvalidArgumentException('Module not found in the request URI.');
        }

        return $parts[3];
    }

    private function parseRequestUri(string $uri): array
    {
        return array_values(array_filter(explode('/', $uri)));
    }
}
