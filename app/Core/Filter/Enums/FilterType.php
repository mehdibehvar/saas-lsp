<?php

namespace App\Core\Filter\Enums;


enum FilterType: int
{
    case Text = 0;
    case TextArea = 2;
    case Select = 3;
    case Checkbox = 4;
    case Switch = 5;
    case Number = 6;
    case Datetime = 7;
    case Color = 8;
}
