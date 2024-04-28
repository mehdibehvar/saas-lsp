<?php

namespace App\Core\General\Utilities;

class StringUtility
{
    public static function wordCount(string $string = null): bool|int
    {
        return preg_match_all('~[\p{L}\'\-\xC2\xAD]+~u', strip_tags($string));
    }

    public static function randomString($length = 4)
    {
        $characters = 'abcdefghijklmnopqrstuvwxyz';
        $charactersLength = strlen($characters);
        $randomString = '';
        for ($i = 0; $i < $length; $i++) {
            $randomString .= $characters[rand(0, $charactersLength - 1)];
        }
        return $randomString;
    }

    public static function checkValidNumeric(mixed $value): bool
    {
        if (!is_string($value)) {
            return false;
        }

        if (is_valid_mobile((string) $value)) {
            return false;
        }

        return is_numeric($value);
    }

    public static function transformMobile(string $mobile): string
    {
        return  number_to_en(trim(str_replace(['+980','+098','+98'], ['0','0','0'], $mobile)));
    }
}
