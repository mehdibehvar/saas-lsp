<?php

namespace App\Core\BPMS\Shared\Enums;

enum FailureReason: int
{
    case PRICE = 1;
    case PRODUCT_NOT_EXIST = 2;
    case PREFER_ONSITE_COURSE = 3;
    case USER_UNAVAILABLE = 4;
    case BAD_EXPERIENCE = 5;
    case NO_CHAPTER_SALES = 6;
    case CANCLED = 7;
    case NO_TIME = 8;
    case ANOTHER_COURSE = 9;
    case OTHER = 40;

    public static function list(): array
    {
        return [
            'PRICE' => 'مربوط به قیمت',
            'CANCLED' => 'انصراف از ثبت نام',
            'NO_TIME' => 'نداشتن زمان کافی برای یادگیری',
            'ANOTHER_COURSE' => 'تهیه کردن یک دوره دیگر',
            'USER_UNAVAILABLE' => 'عدم پاسخگویی کاربر',
            'NO_CHAPTER_SALES' => 'نبودن فروش سرفصلی',
            'BAD_EXPERIENCE' => 'تجربه بد قبلی',
            'PRODUCT_NOT_EXIST' => 'موجود نبودن محصول',
            'PREFER_ONSITE_COURSE' => 'دوره حضوری را ترجیح می دهند',
            'OTHER' => 'بقیه موارد'
        ];
    }

    public function toPersian(): string
    {
        return match ($this) {
            FailureReason::PRICE => 'مربوط به قیمت',
            FailureReason::PRODUCT_NOT_EXIST => 'موجود نبودن محصول',
            FailureReason::PREFER_ONSITE_COURSE => 'دوره حضوری را ترجیح می دهند',
            FailureReason::USER_UNAVAILABLE => 'عدم پاسخگویی کاربر',
            FailureReason::BAD_EXPERIENCE => 'تجربه بد قبلی',
            FailureReason::NO_CHAPTER_SALES => 'نبودن فروش سرفصلی',
            FailureReason::CANCLED => 'انصراف از ثبت نام',
            FailureReason::NO_TIME => 'نداشتن زمان کافی برای یادگیری',
            FailureReason::ANOTHER_COURSE => 'تهیه کردن یک دوره دیگر',
            FailureReason::OTHER => 'بقیه موارد'
        };
    }
}
