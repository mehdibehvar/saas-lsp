<?php

namespace App\Core\Platform\Services\HtmlGenerators\Fields;

use App\Core\Platform\Entities\Setting;
use App\Core\Platform\Services\HtmlGenerators\BaseHtmlGenerator;

class TextareaHtmlGenerator extends BaseHtmlGenerator
{
    public function generate(Setting $setting): string
    {
        $variables = $this->extractCommonVariables($setting);
        return $this->renderView('modules.core.platform.setting.htmlGenerator.textarea', $variables);
    }
}
