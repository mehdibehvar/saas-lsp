<?php

namespace Modules\LMS\Enums;

enum EnrollmentType: int
{
    case Free = 1;
    case Gift = 2;
    case Demo = 3;
    case Paid = 4;
}
