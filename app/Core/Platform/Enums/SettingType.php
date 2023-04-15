<?php

namespace App\Core\Platform\Enums;


enum SettingType: string
{
    case Number = 'number';
    case Text = 'text';
    case TextArea = 'textarea';
    case Json = 'json';
    case Date = 'date';
    case Boolean = 'boolean';
    case Select = 'select';
    case Radio = 'radio';
    case CheckBox = 'checkbox';
    case Email = 'email';
    case File = 'file';

    public function toPersian(): string
    {
        return match ($this) {
            SettingType::Number => 'عددی',
            SettingType::Text => 'متنی',
            SettingType::TextArea => 'باکس متن',
            SettingType::Json => 'جیسون',
            SettingType::Date => 'زمان',
            SettingType::Boolean => 'سوئیچ خاموش و روشن',
            SettingType::Select => 'چند انتخابی',
            SettingType::Radio => 'تک انتخابی',
            SettingType::CheckBox => 'چک باکس',
            SettingType::Email => 'ایمیل',
            SettingType::File => 'فایل',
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

