<?php

namespace Modules\LMS\Enums;

enum ProductAccessType: int
{
    case Subscriber = 1;
    case Private = 2;
    case Organization = 3;
    case Interview = 4;
}
