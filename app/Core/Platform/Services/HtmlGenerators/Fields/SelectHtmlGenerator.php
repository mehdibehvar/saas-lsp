<?php

namespace App\Core\Platform\Services\HtmlGenerators\Fields;

use App\Core\Platform\Entities\Setting;
use App\Core\Platform\Services\HtmlGenerators\BaseHtmlGenerator;

class SelectHtmlGenerator extends BaseHtmlGenerator
{
    public function generate(Setting $setting): string
    {
        $variables = $this->extractCommonVariables($setting);
        $variables['options'] = $setting->options;

        return $this->renderView('modules.core.platform.setting.htmlGenerator.radio', $variables);
    }
}
