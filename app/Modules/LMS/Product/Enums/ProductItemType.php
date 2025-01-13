<?php

namespace App\Modules\LMS\Product\Enums;

use App\Core\General\Contracts\EnumHasPersianListTrait;

enum ProductItemType: int
{
    use EnumHasPersianListTrait;

    case Chapter = 1;
    case Video = 2;
    case Podcast = 3;
    case Text = 4;
    case Quiz = 5;
    case Webinar = 6;
    case Kata = 7;
    case Heading = 8;
    case Form = 9;
    case Contest = 10;
    case Assessment = 11;
    case Intro = 12;
    case Interview = 13;
    case Event = 14;

    public static function certificationDefaultItems(): array
    {
        return [
            0 => [
                'type' => self::Intro->value,
                'title' => 'معرفی',
            ],
            1 => [
                'type' => self::Quiz->value,
                'title' => 'آزمون سطح ساده',
            ],
            2 => [
                'type' => self::Quiz->value,
                'title' => 'آزمون سطح متوسط',
            ],
            3 => [
                'type' => self::Quiz->value,
                'title' => 'آزمون سطح سخت',
            ],
            4 => [
                'type' => self::Quiz->value,
                'title' => 'آزمون سطح چالشی',
            ],
            5 => [
                'type' => self::Kata->value,
                'title' => 'کاتا سطح چالشی',
            ],
            6 => [
                'type' => self::Interview->value,
                'title' => 'مصاحبه',
            ],
        ];
    }

    public static function casesWithName(): array
    {
        $items = [];
        $cases = self::cases();

        foreach ($cases as $case) {
            $items += [$case->name => $case->value];
        }

        return $items;
    }

    public function toPersian(): string
    {
        return match ($this) {
            self::Chapter => 'سرفصل',
            self::Video => 'ویدیو',
            self::Podcast => 'صوت',
            self::Text => 'متنی/ترکیبی',
            self::Quiz => 'آزمون',
            self::Webinar => 'وبینار',
            self::Kata => 'تمرین',
            self::Heading => 'سرتیتر',
            self::Form => 'فرم',
            self::Contest => 'مسابقه',
            self::Assessment => 'ارزیابی',
            self::Intro => 'ویدیو معرفی',
            self::Interview => 'مصاحبه',
            self::Event => 'رویداد',
        };
    }

    public static function englishNameAndPersianValue(): array
    {
        $cases = [];

        foreach (self::cases() as $case) {
            $cases[$case->name] = $case->toPersian();
        }

        return $cases;
    }

    public static function englishNameAndPersianValueExceptHeadingAndChapter(): array
    {
        $cases = self::englishNameAndPersianValue();
        unset($cases['Heading']);
        unset($cases['Chapter']);
        return $cases;
    }
}
