<?php

namespace App\Modules\LMS\Assessment\Enums;

enum FormType: int
{
    case Text = 1;
    case Textarea = 2;
    case RadioButton = 3;
    case CheckBox = 4;
    case Button = 5;
    case Image = 6;
    case Label = 7;
    case File = 8;
    case SelectBox = 9;
}
