<?php

namespace App\Core\Platform\Services\HtmlGenerators;

use App\Core\Platform\Contracts\HtmlGenerator;
use App\Core\Platform\Entities\Setting;

class CheckboxHtmlGenerator implements HtmlGenerator
{
    public function generate(Setting $setting): string
    {
        $html = '';
        $multiple = $setting->payload->is_multiple ?? false;

        foreach ($setting->options as $key => $value) {
            $isChecked = $this->isOptionSelected($setting, $key, $multiple);
            $isLtr = $setting->payload->is_ltr ?? false;
            $html .= "<label class='ms-3 ".($isLtr ? 'ltr' : 'rtl')."'>";
            $html .= "<input type='checkbox' name='{$setting->key}[]' value='{$key}' {$isChecked}> {$value}";
            $html .= '</label>';
        }

        return $html;
    }

    private function isOptionSelected(Setting $setting, string $optionValue, bool $isMultiple): string
    {
        $valueArray = $setting->value ? json_decode($setting->value, true) : [];

        if ($isMultiple && $setting->value) {
            return in_array($optionValue, $valueArray, true) ? 'selected' : '';
        }

        return $optionValue === $setting->value ? 'selected' : '';
    }
}
