<?php

namespace App\Core\Platform\Enums;


enum SettingType: string
{
    case Number = 'number';
    case Text = 'text';
    case TextArea = 'textarea';
    case Date = 'date';
    case Boolean = 'boolean';
    case Select = 'select';
    case Radio = 'radio';
    case CheckBox = 'checkbox';

    public function toPersian(): string
    {
        return match ($this) {
            SettingType::Number => 'عددی',
            SettingType::Text => 'متنی',
            SettingType::TextArea => 'باکس متن',
            SettingType::Date => 'زمان',
            SettingType::Boolean => 'سوئیچ خاموش و روشن',
            SettingType::Select => 'چند انتخابی',
            SettingType::Radio => 'تک انتخابی',
            SettingType::CheckBox => 'چک باکس',
        };
    }

    public function is($type)
    {
        return $this == $type;
    }

    public static function list(): array
    {
        $list = [];
        foreach (SettingType::cases() as $case) {
            $list[$case->value] = $case->toPersian();
        }

        return $list;
    }
}

