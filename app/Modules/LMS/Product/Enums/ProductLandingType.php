<?php

namespace App\Modules\LMS\Product\Enums;

enum ProductLandingType: int
{
    case Micro = 1;
    case Small = 2;
    case Full = 3;
    case Event = 4;

    public function toPersian(): string
    {
        return match ($this) {
            self::Micro => 'میکرو',
            self::Small => 'اسمال',
            self::Full => 'فول',
            self::Event => 'ایونت',
        };
    }

    public function tooltip(): string
    {
        return match ($this) {
            self::Micro => 'شامل یک ویدیو سرفصل محصول و فرم ثبت نام',
            self::Small => 'شامل ویدیو توضیحات سرفصل و فرم ثبت نام به همراه جزئیات محصول',
            self::Full => 'کامل‌ترین لندینگ با همه اطلاعات محصول',
            self::Event => 'مناسب برای محصولات از نوع وبینار همایش و کنفرانس',
        };
    }

    public function name(): string
    {
        return str($this->name)->lower()->value();
    }
}
