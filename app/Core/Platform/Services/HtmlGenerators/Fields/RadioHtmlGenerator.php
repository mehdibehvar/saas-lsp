<?php

namespace App\Core\Platform\Services\HtmlGenerators\Fields;

use App\Core\Platform\Entities\Setting;
use App\Core\Platform\Services\HtmlGenerators\BaseHtmlGenerator;

class RadioHtmlGenerator extends BaseHtmlGenerator
{
    public function generate(Setting $setting): string
    {
        $html = '';
        $isLtr = $setting->payload->is_ltr ?? false;

        foreach ($setting->options as $key => $value) {
            $checked = $this->isOptionSelected($setting, $key);
            $html .= "<label class='ms-3 ".($isLtr ? 'ltr' : 'rtl')."'>";
            $html .= "<input type='radio' name='{$setting->key}' value='{$key}' {$checked}> {$value}";
            $html .= '</label>';
        }

        return $html;
    }
}
