<?php

namespace App\Core\Attribute\Enums;


use App\Core\General\Contracts\EnumHasPersianListTrait;

enum AttributeType: string
{
    use EnumHasPersianListTrait;

    case Text = 'text';
    case TextArea = 'text_area';
    case Select = 'select';
    case Checkbox = 'checkbox';
    case Switch = 'switch';
    case Number = 'number';
    case Datetime = 'datetime';
    case Color = 'color';


    public function toPersian()
    {
        return match ($this) {
            self::Text => 'متن',
            self::TextArea => 'متن طولانی',
            self::Select => 'چند گزینه‌ای',
            self::Checkbox => 'چک باکس',
            self::Switch => 'سوییچ',
            self::Number => 'عدد',
            self::Datetime => 'تاریخ',
            self::Color => 'رنگ'
        };
    }
}
