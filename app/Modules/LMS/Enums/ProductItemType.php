<?php

namespace Modules\LMS\Enums;

enum ProductItemType: int
{
    case Chapter = 1;
    case Video = 2;
    case Podcast = 3;
    case Text = 4;
    case Quiz = 5;
    case Webinar = 6;
    case Kata = 7;
    case Heading = 8;
    case Form = 9;
//    case Certification = 10;
    case Contest = 10;
    case Assessment = 11;
    case Intro = 12;
    case Interview = 13;
}
