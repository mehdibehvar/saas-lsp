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

namespace App\Core\Platform\View;

use App\Core\General\Services\ResponseFactory\WebResponse;
use App\Core\Platform\Contracts\ModuleSettings;
use Illuminate\View\Component;

class SettingModules extends Component
{
    private static array $moduleSettings = [];

    public function __construct(
        public string $type,
        public string $module
    ) {
    }


    public function render()
    {
        if (!isset(self::$moduleSettings[$this->module])) {
            return '';
        }
        $moduleSetting = resolve(self::$moduleSettings[$this->module]);


        if ('tab' === $this->type) {
            return WebResponse::viewRender(
                'modules.core.platform.setting.partials._setting-tab',
                [
                    'tabs' => $moduleSetting->tabs(),
                ]
            );
        }

        return $moduleSetting->content();
    }
}
