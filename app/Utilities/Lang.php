<?php

namespace App\Utilities;

class Lang
{
    public static function toPersian(int|string $number): int
    {
        $fa_num = array('۰', '۱', '۲', '۳', '۴', '۵', '۶', '۷', '۸', '۹');
        $en_num = array('0', '1', '2', '3', '4', '5', '6', '7', '8', '9');
        return (int)str_replace($en_num, $fa_num, (string)$number);
    }

    public static function toEnglish(int|string $number): int
    {
        $fa_num = array('۰', '۱', '۲', '۳', '۴', '۵', '۶', '۷', '۸', '۹');
        $en_num = array('0', '1', '2', '3', '4', '5', '6', '7', '8', '9');
        return (int)str_replace($fa_num, $en_num, (string)$number);
    }
}
