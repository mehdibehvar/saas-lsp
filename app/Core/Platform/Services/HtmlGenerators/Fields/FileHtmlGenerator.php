<?php

namespace App\Core\Platform\Services\HtmlGenerators\Fields;

use App\Core\Platform\Entities\Setting;
use App\Core\Platform\Services\HtmlGenerators\BaseHtmlGenerator;

class FileHtmlGenerator extends BaseHtmlGenerator
{
    public function generate(Setting $setting): string
    {
        $variables = $this->extractCommonVariables($setting);
        $variables['fileUrl'] = $setting->value;
        $variables['entityType'] = $setting->getMorphClass();
        $variables['entityId'] = $setting->id;

        return $this->renderView('modules.core.platform.setting.htmlGenerator.file', $variables);
    }
}
