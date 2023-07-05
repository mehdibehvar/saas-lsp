<?php

namespace App\Modules\LMS\Enrollment\Enums;

use App\Core\General\Contracts\EnumHasPersianListTrait;
use App\Modules\HLMS\Entities\Course;
use App\Modules\LMS\Product\Entities\Product;
use App\Modules\LMS\Product\Entities\ProductItem;

enum EnrollmentType: int
{
    use EnumHasPersianListTrait;

    case Product = 1;
    case Chapter = 2;
    case Session = 3;
    case HlmsCourse = 4;

    public function toPersian(): string
    {
        return match ($this) {
            self::Product => 'محصول',
            self::Chapter => 'سرفصل',
            self::Session => 'جلسه',
            self::HlmsCourse => 'دوره آموزشی هاروارد',
        };
    }

    public function toEntityType()
    {
        return match ($this) {
            self::Product => Product::class,
            self::Chapter, self::Session => ProductItem::class,
            self::HlmsCourse => Course::class,
        };
    }
}
