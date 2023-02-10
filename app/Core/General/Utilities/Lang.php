<?php

namespace App\Core\General\Utilities;

class Lang
{
    public static function toPersian(int|string $number): string
    {
        $faName = array('۰', '۱', '۲', '۳', '۴', '۵', '۶', '۷', '۸', '۹');
        $enName = array('0', '1', '2', '3', '4', '5', '6', '7', '8', '9');
        return str_replace($enName, $faName, (string)$number);
    }

    public static function toEnglish(int|string $number): int
    {
        $faName = array('۰', '۱', '۲', '۳', '۴', '۵', '۶', '۷', '۸', '۹');
        $enName = array('0', '1', '2', '3', '4', '5', '6', '7', '8', '9');
        return (int)str_replace($faName, $enName, (string)$number);
    }

    public static function toPersianPrice(int|string $price): string
    {
        return self::toPersian(number_format($price));
    }
}
