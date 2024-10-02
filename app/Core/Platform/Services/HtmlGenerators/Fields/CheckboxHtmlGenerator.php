<?php

namespace App\Core\Platform\Services\HtmlGenerators\Fields;

use App\Core\Platform\Entities\Setting;
use App\Core\Platform\Services\HtmlGenerators\BaseHtmlGenerator;

class CheckboxHtmlGenerator extends BaseHtmlGenerator
{
    public function generate(Setting $setting): string
    {
        $variables = $this->extractCommonVariables($setting);
        $variables['options'] = $setting->options;
        $variables['multiple'] = $setting->payload->is_multiple ?? false;

        return $this->renderView('modules.core.platform.setting.htmlGenerator.checkbox', $variables);
    }
}
