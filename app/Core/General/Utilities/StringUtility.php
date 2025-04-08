<?php

declare(strict_types = 1);

/*
 * This file is part of the LSP API and Panels projects
 *
 * Copyright (c) >= 2023 LSP
 *
 * file that was distributed with this source code.
 *
 * Feel free to edit as you please, and have fun.
 * Please follow OOP, SOLID and linux philosophy in development and becarefull about anti-patterns
 *
 * @CTO Mehrdad Dadkhah <dadkhah.ir@gmail.com>
 */

namespace App\Core\General\Utilities;

class StringUtility
{
    public static function wordCount(?string $string = null): bool|int
    {
        return preg_match_all('~[\p{L}\'\-\xC2\xAD]+~u', strip_tags($string));
    }

    public static function randomString($length = 4)
    {
        $characters       = 'abcdefghijklmnopqrstuvwxyz';
        $charactersLength = \strlen($characters);
        $randomString     = '';
        for ($i = 0; $i < $length; ++$i) {
            $randomString .= $characters[random_int(0, $charactersLength - 1)];
        }

        return $randomString;
    }

    public static function checkValidNumeric(mixed $value): bool
    {
        if (!\is_string($value)) {
            return false;
        }

        $value = trim($value);
        if (is_valid_mobile((string) $value)) {
            return false;
        }

        if (is_valid_mobile(self::transformMobile((string) $value))) {
            return false;
        }

        return is_numeric($value) && !(str_starts_with($value, '0') && \strlen($value) > 1);
    }

    public static function transformMobile(string $mobile): string
    {
        $mobile = str_replace(['+980', '+098', '+98'], ['0', '0', '0'], number_to_en(trim($mobile)));
        $mobile = str_replace_start('0098', '09', (string) $mobile);
        $mobile = str_replace_start('009', '09', (string) $mobile);

        $mobile = preg_replace('/[^0-9]/', '', $mobile);
        if (!str_starts_with($mobile, '0') && 10 === \strlen($mobile)) {
            $mobile = '0' . $mobile;
        }

        return $mobile;
    }

    public static function fetchNumbers(string $string): string
    {
        return preg_replace('/\D/', '', $string);
    }
    
    public static function normalizeSearchKey(?string $searchKey): string
    {
        if (empty($searchKey)) {
            return $searchKey;
        }

        if (CustomValidator::isMobileValid($searchKey)) {
            return self::transformMobile($searchKey);
        }

        return $searchKey;
    }
}
