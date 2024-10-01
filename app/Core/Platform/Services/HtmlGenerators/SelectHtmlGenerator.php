<?php

namespace App\Core\Platform\Services\HtmlGenerators;

use App\Core\Platform\Contracts\HtmlGenerator;
use App\Core\Platform\Entities\Setting;

class SelectHtmlGenerator implements HtmlGenerator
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

    private function isOptionSelected(Setting $setting, string $optionValue, bool $isMultiple): string
    {
        $valueArray = $setting->value ? json_decode($setting->value, true) : [];

        if ($isMultiple && $setting->value) {
            return in_array($optionValue, $valueArray, true) ? 'selected' : '';
        }

        return $optionValue === $setting->value ? 'selected' : '';
    }
}
