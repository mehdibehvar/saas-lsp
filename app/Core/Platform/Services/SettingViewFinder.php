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

namespace App\Core\Platform\Services;

use App\Core\Platform\Entities\Setting;

class SettingViewFinder
{
    public function findViewPath(Setting $setting): ?string
    {
        $modulePath    = $this->findModulePath($setting);
        $subModulePath = $this->findSubModulePath($setting);
        $tabSlugPath   = $this->findTabSlugPath($setting);
        $viewPath      = "{$modulePath}{$subModulePath}.{$tabSlugPath}_settings";

        return view()->exists($viewPath) ? $viewPath : null;
    }

    protected function findModulePath(Setting $setting): string
    {
        return 'core' === $setting->module
            ? "modules.core.{$setting->module}"
            : "modules.{$setting->module}";
    }

    protected function findSubModulePath(Setting $setting): string
    {
        return !empty($setting->sub_module) ? "-{$setting->sub_module}" : '';
    }

    protected function findTabSlugPath(Setting $setting): string
    {
        return isset($setting->tab['slug']) ? "{$setting->tab['slug']}" : '';
    }
}
