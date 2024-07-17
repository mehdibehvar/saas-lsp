<?php

namespace App\Modules\LMS\Product\Services;

class ProductQuickPayService
{
    public static function validate(?string $quickPayLinks = null): bool
    {
        $quickPayLines = array_filter($quickPayLinks ? explode(PHP_EOL, $quickPayLinks) : []);

        foreach ($quickPayLines as $quickPayLine) {
            if (count(explode('|', $quickPayLine)) !== 5) {
                return false;
            }
        }

        return true;
    }

    public static function explode(?string $quickPayLinks = null): array
    {
        $quickPayLines = array_filter($quickPayLinks ? explode(PHP_EOL, $quickPayLinks) : []);

        $quickPays = [];
        foreach ($quickPayLines as $quickPayLine) {
            list($prepay_discount, $pay_link, $title, $subtitle, $button_text) = explode('|', $quickPayLine);
            $quickPays[] = compact('prepay_discount', 'pay_link', 'title', 'subtitle', 'button_text');
        }

        return $quickPays;
    }

    public static function implode(array $quickPayLinks): string
    {
        $quickPays = [];
        foreach ($quickPayLinks as $quickPayLink) {
            extract($quickPayLink);
            $quickPays[] = "$prepay_discount|$pay_link|$title|$subtitle|$button_text";
        }

        return trim(implode(PHP_EOL, $quickPays));
    }
}
