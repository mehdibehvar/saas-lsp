<?php

namespace App\Core\General\Utilities;

class StringUtility
{
    public static function wordCount(string $string = null): bool|int
    {
        return preg_match_all('~[\p{L}\'\-\xC2\xAD]+~u', strip_tags($string));
    }
}
