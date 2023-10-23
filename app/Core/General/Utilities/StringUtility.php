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
}
