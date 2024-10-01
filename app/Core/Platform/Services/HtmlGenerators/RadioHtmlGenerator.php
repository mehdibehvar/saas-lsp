<?php

namespace App\Core\Platform\Services\HtmlGenerators;

use App\Core\Platform\Contracts\HtmlGenerator;
use App\Core\Platform\Entities\Setting;

class RadioHtmlGenerator implements HtmlGenerator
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

    private function isOptionSelected(Setting $setting, string $optionValue): string
    {
        return $optionValue === $setting->value ? 'selected' : '';
    }
}
