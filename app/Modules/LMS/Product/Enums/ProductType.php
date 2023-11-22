<?php

namespace App\Modules\LMS\Product\Enums;

use App\Core\General\Contracts\EnumCasesWithName;
use App\Core\General\Contracts\EnumHasPersianListTrait;

enum ProductType: int
{
    use EnumHasPersianListTrait, EnumCasesWithName;

    case OnlineCourse = 10;
    case OnlineWebinar = 20;
    case SubscriptionChannel = 30;
    case InPersonCourse = 40;
    case InPersonWorkshop = 50;
    case InPersonConference = 60;
    case OnlineAssessment = 70;
    case OnlineContest = 75;
    case DigitalProduct = 80;

    public function toPersian(): string
    {
        return match ($this) {
            self::OnlineCourse => 'مجازی - دوره آموزشی',
            self::OnlineWebinar => 'مجازی - وبینار',
            self::SubscriptionChannel => 'مجازی - کانال اشتراکی',
            self::InPersonCourse => 'حضوری - دوره آموزشی',
            self::InPersonWorkshop => 'حضوری - کارگاه',
            self::InPersonConference => 'حضوری - همایش',
            self::OnlineAssessment => 'آزمون و ارزیابی آنلاین',
            self::OnlineContest => 'مسابقه آنلاین',
            self::DigitalProduct => 'محصول دیجیتال - کتاب',
        };
    }

}
