<?php

namespace App\Core\Platform\Services;

use App\Core\Platform\Entities\Setting;

class SettingViewResolver
{
    public function resolve(Setting $setting): ?string
    {
        $viewName = strtolower("{$setting->module}_{$setting->sub_module}_{$setting->tab}");
        return view()->exists("settings.{$viewName}") ? "settings.{$viewName}" : null;
    }
}
