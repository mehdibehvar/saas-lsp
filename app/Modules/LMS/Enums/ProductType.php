<?php

namespace Modules\LMS\Enums;

enum ProductType: int
{
    case ExpertCourse = 1;
    case Webinar = 2;
    case Live = 3;
    case Assessment = 4;
    case Contest = 5;
    case MiniCourse = 6;
    case Channel = 7;
}
