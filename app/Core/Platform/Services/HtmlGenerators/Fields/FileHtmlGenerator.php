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

class FileHtmlGenerator extends BaseHtmlGenerator
{
    public function generate(Setting $setting): string
    {
        $variables               = $this->extractCommonVariables($setting);
        $variables['fileUrl']    = $setting->value;
        $variables['entityType'] = $setting->getMorphClass();
        $variables['entityId']   = $setting->id;

        return $this->renderView('modules.core.platform.setting.htmlGenerator.file', $variables);
    }
}
