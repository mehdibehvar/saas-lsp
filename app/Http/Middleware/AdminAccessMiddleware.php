<?php

namespace App\Http\Middleware;

use App\Core\Access\Enums\PermissionType;
use App\Core\User\Entities\User;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use InvalidArgumentException;
use Symfony\Component\HttpKernel\Exception\AccessDeniedHttpException;

class AdminAccessMiddleware
{
    public function handle(Request $request, Closure $next)
    {
        $this->checkUserAuthentication(auth()->user());

        if ($this->isAdminRoute($request->route()?->getName()))
            $this->checkAdminAccess($request);

        return $next($request);
    }

    private function checkUserAuthentication(?User $user): void
    {
        if (!$user) throw new AccessDeniedHttpException('Unauthenticated.');
    }

    private function isAdminRoute(?string $routeName): bool
    {
        return $routeName && Str::contains($routeName, ['.admin.', '.v3.']);
    }

    private function checkAdminAccess(Request $request): void
    {
        $module = $this->extractModuleFromUrl($request->getRequestUri());
        $requiredRoleLevel = $this->getRequiredRoleLevel($request->method());

        if (!has_access($requiredRoleLevel->value, $module))
            throw new AccessDeniedHttpException('Insufficient permissions.');
    }

    private function getRequiredRoleLevel(string $method): PermissionType
    {
        $methodAccessMap = config("admin_access_control");

        if (!isset($methodAccessMap[$method]))
            throw new \InvalidArgumentException(
                "Access level not defined for method: {$method}"
            );

        return $methodAccessMap[$method];
    }

    private function extractModuleFromUrl(string $requestUri): string
    {
        $parts = explode('/', $requestUri);

        if (empty($parts[4])) throw new InvalidArgumentException(
            'Module not found in the request URI.'
        );

        return $parts[4];
    }
}
