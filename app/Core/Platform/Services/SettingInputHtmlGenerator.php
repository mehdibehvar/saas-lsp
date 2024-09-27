<?php

namespace App\Core\Platform\Services;

use App\Core\Platform\Entities\Setting;
use Illuminate\Support\Facades\Log;

class SettingInputHtmlGenerator
{
    public function generate(Setting $setting)
    {
        $method = 'generate' . ucfirst($setting->type->value) . 'Html';
        return method_exists($this, $method) ? $this->$method($setting) : '';
    }
    private function generateTextHtml(Setting $setting): string
    {
        return $this->generateInputHtml($setting, 'text');
    }
    private function generateNumberHtml(Setting $setting): string
    {
        return $this->generateInputHtml($setting, 'number');
    }
    private function generateEmailHtml(Setting $setting): string
    {
        return $this->generateInputHtml($setting, 'email');
    }

    private function generateDateHtml(Setting $setting): string
    {
        return "<input type='text' name='{$setting->key}' value='{$setting->value}'
                   class='datepicker ltr pdp-el'>";
    }
    private function generateCheckboxHtml(Setting $setting): string
    {
        $html = '';
        $multiple = $setting->payload->is_multiple ?? false;
        foreach ($setting->options as $key => $value) {
            $isChecked = $this->isOptionSelected($setting, $key, $multiple);
            $isLtr = $setting->payload->is_ltr ?? false;
            $html .= "<label class='ms-3 " . ($isLtr ? 'ltr' : 'rtl') . "'>";
            $html .= "<input type='checkbox' name='{$setting->key}[]' value='{$key}' {$isChecked}> {$value}";
            $html .= "</label>";
        }
        return $html;
    }

    private function generateTextareaHtml(Setting $setting): string
    {
        return $this->generateTextareaLikeHtml($setting, '');
    }
    private function generateJsonHtml(Setting $setting): array
    {
        // بررسی می‌کنیم که آیا value به درستی یک JSON است
        $value = $setting['value'];

        // دیکد کردن JSON به آرایه
        return json_decode($value, true);
    }

    private function generateSelectHtml(Setting $setting): string
    {
        $multiple = $setting->payload->is_multiple ?? false;
        $isLtr = $setting->payload->is_ltr ?? false;
        $class = 'select2 ' . ($isLtr ? 'ltr' : 'rtl');

        $html = "<select name='{$setting->key}" . ($multiple ? '[]' : '') . "' class='{$class}' " .
            ($multiple ? 'multiple' : '') . ">";
        $html .= "<option disabled>انتخاب کنید ...</option>";

        foreach ($setting->options as $key => $value) {
            $selected = $this->isOptionSelected($setting, $key, $multiple);
            $html .= "<option value='{$key}' {$selected}>{$value}</option>";
        }

        $html .= "</select>";
        return $html;
    }


    private function generateRadioHtml(Setting $setting): string
    {
        return $this->generateRadioCheckboxHtml($setting, 'radio');
    }

    private function generateFileHtml(Setting $setting): string
    {
        $html = "<v-uploader :simple-uploader='true' :has-preview='true'
entity-type='{$setting->getMorphClass()}' entity-id='{$setting->id}' thumb-class='full-width'
uploader-text='{$setting->title}' key-name='{$setting->key}'></v-uploader>";
        if ($setting->value) {
            $html .= "<a target='_blank' href='{$setting->value}' class='fs-13
text-secondary-70'>{$setting->value}</a>";
        }
        return $html;
    }
    private function generateBooleanHtml(Setting $setting): string
    {
        return "<input type='checkbox' name='{$setting->key}' value='1' " . ($setting->value ?
                'checked' : '') . " class='switch'>";
    }

    private function generateEnumHtml(Setting $setting): string
    {
        if (!isset($setting->payload->namespace) ||
            !method_exists($setting->payload->namespace, 'cases')) {
            return '';
        }
        $multiple = $setting->payload->is_multiple ?? false;
        $class = 'select2 ' . ($setting->payload->is_ltr ? 'ltr' : '');
        $html = "<select name='{$setting->key}" . ($multiple ? '[]' : '') . "' class='{$class}' " .
            ($multiple ? 'multiple' : '') . ">";
        $html .= "<option>کنید انتخاب ...>/option>";
        foreach ($setting->payload->namespace::cases() as $case) {
            $selected = $this->isOptionSelected($setting, $case->value, $multiple);
            $label = method_exists($case, 'toPersian') ? $case->toPersian() : $case->name;
            $html .= "<option value='{$case->value}' {$selected}>{$label}</option>";
        }
        $html .= "</select>";
        return $html;
    }

    private function generateEntityHtml(Setting $setting): string
    {
        if (!isset($setting->payload->entity) || !isset($setting->payload->method) ||
            !method_exists($setting->payload->entity, $setting->payload->method)) {
            return '';
        }
        $multiple = $setting->payload->is_multiple ?? false;
        $class = 'select2 ' . ($setting->payload->is_ltr ? 'ltr' : '');
        $html = "<select name='{$setting->key}" . ($multiple ? '[]' : '') . "' class='{$class}' " .
            ($multiple ? 'multiple' : '') . ">";
        $html .= "<option>کنید انتخاب ...>/option>";
        foreach ($setting->payload->entity::{$setting->payload->method}() as $value => $label)
        {
            $selected = $this->isOptionSelected($setting, $value, $multiple);
            $html .= "<option value='{$value}' {$selected}>{$label}</option>";
        }
        $html .= "</select>";
        return $html;
    }

    private function generateColorHtml(Setting $setting): string
    {
        return "<div class='input-group ltr'>
                <input type='color' class='min-w-fit color' autocomplete='off' style='max-width:
                60px;height:46px' value='{$setting->value}'>
                <input type='text' name='{$setting->key}' class='base-color'
                value='{$setting->value}'>
                </div>";
    }

    private function generateInputHtml(Setting $setting, $type): string
    {
        $isLtr = $setting->payload->is_ltr ?? false;
        return "<input type='{$type}' name='{$setting->key}' value='{$setting->value}' class='" .
            ($isLtr ? 'ltr' : 'rtl') . "'>";
    }

    private function generateTextareaLikeHtml(Setting $setting, $extraClass): string
    {
        $isLtr = $setting->payload->is_ltr ?? false;
        $class = $extraClass . ($isLtr ? ' ltr' : ' rtl');

        return "<textarea name='{$setting->key}' class='{$class}'>{$setting->value}</textarea>";
    }

    private function generateRadioCheckboxHtml(Setting $setting, $type): string
    {
        $html = '';
        $isLtr = $setting->payload->is_ltr ?? false; // بررسی جهت متن
        foreach ($setting->options as $key => $value) {
            $checked = $this->isOptionSelected($setting, $key, $type === 'checkbox');
            // کلاس بر اساس جهت متن
            $html .= "<label class='ms-3 " . ($isLtr ? 'ltr' : 'rtl') . "'>";
            $html .= "<input type='{$type}' name='{$setting->key}" . ($type === 'checkbox' ? '[]' : '') .
                "' value='{$key}' {$checked}> {$value}";
            $html .= "</label>";
        }
        return $html;
    }

    private function isOptionSelected(Setting $setting, $optionValue, $isMultiple): string
    {
        $valueArray = $setting->value ? json_decode($setting->value, true) : [];

        if ($isMultiple && $setting->value) {
            return in_array($optionValue, $valueArray) ? 'selected' : '';
        }
        return $optionValue == $setting->value ? 'selected' : '';
    }

}
