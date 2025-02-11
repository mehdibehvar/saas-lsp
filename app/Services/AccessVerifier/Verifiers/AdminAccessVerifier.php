<?php

namespace App\Services\AccessVerifier\Verifiers;

use App\Core\Access\Enums\PermissionType;
use App\Core\General\Services\ResponseFactory\AccessResponse;
use App\Services\AccessVerifier\Contracts\BaseVerifier;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use InvalidArgumentException;

class AdminAccessVerifier extends BaseVerifier
{
    private array $methodPermissionMap = [
        'GET' => PermissionType::Read,
        'POST' => PermissionType::Create,
        'PUT' => PermissionType::Update,
        'PATCH' => PermissionType::Update,
        'DELETE' => PermissionType::Delete,
    ];

    public function verify(Request $request): AccessResponse
    {
        $this->verifyIsAdminRoute($request);

        $module = $this->extractModuleFromUri($request);
        $requiredPermission = $this->methodPermissionMap[$request->method()];

        if (!has_access($requiredPermission->value, $module)) {
            return AccessResponse::deny(
                sprintf(
                    'شما دسترسی لازم برای %s ماژول %s را ندارید',
                    $requiredPermission->toPersian(),
                    $module
                )
            );
        }

        return $this->next($request);
    }

    private function verifyIsAdminRoute(Request $request): void
    {
        $currentRouteName = $request->route()->getName();

        if (!($currentRouteName && Str::containsAll($currentRouteName, ['.admin.', '.v3.']))) {
            $this->next($request);
        }
    }

    private function extractModuleFromUri(Request $request): string
    {
        $uri = trim($request->route()->getPrefix(), '/');
        $uriParts = explode('/', $uri);

        return $uriParts[3] ??
            throw new InvalidArgumentException('Module not found in the request URI.');
    }
}
