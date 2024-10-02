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

namespace App\Core\Platform\Services\HtmlGenerators\Fields;

use App\Core\Platform\Entities\Setting;
use App\Core\Platform\Services\HtmlGenerators\BaseHtmlGenerator;

class FileEntityHtmlGenerator extends BaseHtmlGenerator
{
    public function generate(Setting $setting): string
    {
        if (!isset($setting->payload->entity) || !isset($setting->payload->method)
                                              || !method_exists($setting->payload->entity, $setting->payload->method)) {
            return '';
        }

        $options  = $setting->payload->entity::{$setting->payload->method}();
        $multiple = $setting->payload->is_multiple ?? false;

        $variables                   = $this->extractCommonVariables($setting);
        $variables['options']        = $options;
        $variables['multiple']       = $multiple;
        $variables['selectedValues'] = $setting->value;

        return $this->renderView('modules.core.platform.setting.htmlGenerator.file_entity', $variables);
    }
}
