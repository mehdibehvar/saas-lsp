<?php

namespace App\Core\Filter\Enums;


use App\Core\General\Contracts\EnumHasPersianListTrait;

enum FilterType: string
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
            self::Select => 'سلکت باکس',
            self::Checkbox => 'چک باکس',
            self::Switch => 'سوییچ',
            self::Number => 'شماره',
            self::Datetime => 'تاریخ',
            self::Color => 'رنگ'
        };
    }
}
