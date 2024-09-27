<?php

namespace App\Core\Platform\Services;

use App\Core\Platform\Entities\Setting;
use Illuminate\Support\Facades\Log;

class SettingViewResolver
{

    public function build(Setting $setting): ?string
    {
        $modulePath = $this->resolveModulePath($setting);
        $subModulePath = $this->resolveSubModulePath($setting);
        $tabSlugPath = $this->resolveTabSlugPath($setting);
        $viewPath = "{$modulePath}{$subModulePath}.{$tabSlugPath}_settings";

        return view()->exists($viewPath) ? $viewPath : null;
    }

    protected function resolveModulePath($setting): string
    {
        return $setting->module === 'core'
            ? "modules.core.{$setting->module}"
            : "modules.{$setting->module}";
    }

    protected function resolveSubModulePath($setting): string
    {
        return !empty($setting->sub_module) ? "-{$setting->sub_module}" : '';
    }

    protected function resolveTabSlugPath($setting): string
    {
        return isset($setting->tab['slug']) ? "{$setting->tab['slug']}" : '';
    }
}
