<?php

namespace App\Core\Platform\Services\HtmlGenerators\Fields;

use App\Core\Platform\Entities\Setting;
use App\Core\Platform\Services\HtmlGenerators\BaseHtmlGenerator;

class FileEntityHtmlGenerator extends BaseHtmlGenerator
{
    public function generate(Setting $setting): string
    {
        if (!isset($setting->payload->entity) || !isset($setting->payload->method) ||
            !method_exists($setting->payload->entity, $setting->payload->method)) {
            return '';
        }

        $options = $setting->payload->entity::{$setting->payload->method}();
        $multiple = $setting->payload->is_multiple ?? false;

        $variables = $this->extractCommonVariables($setting);
        $variables['options'] = $options;
        $variables['multiple'] = $multiple;
        $variables['selectedValues'] = $setting->value;

        return $this->renderView('modules.core.platform.setting.htmlGenerator.file_entity', $variables);
    }
}
