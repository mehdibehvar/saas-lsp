<?php

namespace App\Core\Platform\Services\HtmlGenerators\Fields;

use App\Core\Platform\Entities\Setting;
use App\Core\Platform\Services\HtmlGenerators\BaseHtmlGenerator;

class SelectHtmlGenerator extends BaseHtmlGenerator
{
    public function generate(Setting $setting): string
    {
        $multiple = $setting->payload->is_multiple ?? false;
        $isLtr = $setting->payload->is_ltr ?? false;
        $class = 'select2 '.($isLtr ? 'ltr' : 'rtl');

        $html = "<select name='{$setting->key}".($multiple ? '[]' : '')."' class='{$class}' ".($multiple ? 'multiple' : '').'>';
        $html .= '<option disabled>انتخاب کنید ...</option>';

        foreach ($setting->options as $key => $value) {
            $selected = $this->isOptionSelected($setting, $key, $multiple);
            $html .= "<option value='{$key}' {$selected}>{$value}</option>";
        }

        $html .= '</select>';

        return $html;
    }
}
