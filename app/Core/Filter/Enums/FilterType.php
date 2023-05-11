<?php

namespace App\Core\Filter\Enums;


enum FilterType: string
{
    case Text = 'text';
    case TextArea = 'text_area';
    case Select = 'select';
    case Checkbox = 'checkbox';
    case Switch = 'switch';
    case Number = 'number';
    case Datetime = 'datetime';
    case Color = 'color';
}
