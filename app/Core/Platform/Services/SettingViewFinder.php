<?php

declare(strict_types=1);

namespace App\Core\Platform\Services;

use App\Core\Platform\Entities\Setting;

class SettingViewFinder
{
    public function findViewPath(Setting $setting): string | null
    {
        $modulePath = $this->findModulePath($setting);
        $subModulePath = $this->findSubModulePath($setting);
        $tabSlugPath = $this->findTabSlugPath($setting);
        $viewPath = "{$modulePath}{$subModulePath}.{$tabSlugPath}_settings";
        return view()->exists($viewPath) ? $viewPath : null;
    }

    protected function findModulePath(Setting $setting): string
    {
        return $setting->module === 'core'
            ? "modules.core.{$setting->module}"
            : "modules.{$setting->module}";
    }

    protected function findSubModulePath(Setting $setting): string
    {
        return ! empty($setting->sub_module) ? "-{$setting->sub_module}" : '';
    }

    protected function findTabSlugPath(Setting $setting): string
    {
        return isset($setting->tab['slug']) ? "{$setting->tab['slug']}" : '';
    }
}
