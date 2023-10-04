<?php

namespace App\Core\Access\Services;

use App\Core\Platform\Entities\Platform;
use App\Core\User\Facades\UserService;

class MenuService
{
    public function isSubModuleReady(array $subModule, Platform $module): bool
    {
        if (!isset($subModule['url'])) {
            return false;
        }

        if (isset($subModule['sub_module'])) {
            if (is_null(modules($subModule['sub_module'])) or !modules($subModule['sub_module'])->is_active) {
                return false;
            }
        }

        if (isset($subModule['min_access'])) {
            if (!has_min_access($subModule['min_access'], ($subModule['sub_module'] ?? $module->slug))) {
                return false;
            }
        }

        return true;
    }

    public function activeSubModule($subModule, Platform $module): string
    {
        if (
            request()->fullUrl() == $subModule['url']
            or ((request()->get('module') == $module->slug or request()->get('menu') == $module->slug) and request()->url() == strtok($subModule['url'], '?'))
            or (!request()->has('module') && !request()->has('menu') && request()->url() == strtok($subModule['url'], '?'))
        ) {
            return 'active';
        }

        return '';
    }

    public function canSeeTheModule(Platform $module): bool
    {
        return has_access('menu', $module->slug) and $module->is_active;
    }

    public function canUserSeeThePlatformMenu(): bool
    {
        return UserService::user()->hasPosition('platform_owner');
    }

    public function expandMenu(Platform $module): string
    {
        if (
            (!request()->has('module') and !request()->has('menu') and request()->segment(1) == $module->slug)
            or request()->get('module') == $module->slug
            or request()->get('menu') == $module->slug
            or $module->is_expanded
        ) {
            return 'expanded';
        }

        return '';
    }
}
