<?php

namespace Modules\Product\Enums;

enum ProductType: int
{
    case EXPERT_COURSE = 1;
    case WEBINAR = 2;
    case LIVE = 3;
    case ASSESSMENT = 4;
    case CONTEST = 5;
    case MINI_COURSE = 6;
    case CHANNEL = 7;
}
