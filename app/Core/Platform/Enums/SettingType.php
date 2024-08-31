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
    case Enum = 'enum';
    case Entity = 'entity';
    case Color = 'color';

    public function toPersian(): string
    {
        return match ($this) {
            self::Number => 'عددی',
            self::Text => 'متنی',
            self::TextArea => 'باکس متن',
            self::Json => 'جیسون',
            self::Date => 'زمان',
            self::Boolean => 'سوئیچ خاموش و روشن',
            self::Select => 'چند انتخابی',
            self::Radio => 'تک انتخابی',
            self::CheckBox => 'چک باکس',
            self::Email => 'ایمیل',
            self::File => 'فایل',
            self::Enum => 'اینام',
            self::Entity => 'موجودیت',
            self::Color => 'رنگ',
        };
    }

    public function isNumber()
    {
        return $this == self::Number;
    }

    public function isText()
    {
        return $this == self::Text;
    }

    public function isTextarea()
    {
        return $this == self::TextArea;
    }

    public function isJson()
    {
        return $this == self::Json;
    }

    public function isDate()
    {
        return $this == self::Date;
    }

    public function isBoolean()
    {
        return $this == self::Boolean;
    }

    public function isSelect()
    {
        return $this == self::Select;
    }

    public function isRadio()
    {
        return $this == self::Radio;
    }

    public function isCheckbox()
    {
        return $this == self::CheckBox;
    }

    public function isEmail()
    {
        return $this == self::Email;
    }

    public function isFile()
    {
        return $this == self::File;
    }

    public function isEnum()
    {
        return $this == self::Enum;
    }

    public function isEntity()
    {
        return $this == self::Entity;
    }

    public function isColor()
    {
        return $this == self::Color;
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
