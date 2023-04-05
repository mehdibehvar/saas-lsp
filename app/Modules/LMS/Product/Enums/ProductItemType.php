<?php

namespace App\Modules\LMS\Product\Enums;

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
    case Contest = 10;
    case Assessment = 11;
    case Intro = 12;
    case Interview = 13;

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
}
