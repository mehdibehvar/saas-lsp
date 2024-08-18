<?php

namespace App\Modules\LMS\Product\Enums;

use App\Core\General\Contracts\EnumCasesWithName;
use App\Core\General\Contracts\EnumHasPersianListTrait;

enum ProductType: int
{
    use EnumHasPersianListTrait, EnumCasesWithName;

    case Online = 1;
    case Offline = 2;
    case Webinar = 3;
    case Onsite = 4;
    case Conference = 5;
    case DigitalProduct = 6;
    case Roadmap = 7;
    case Channel = 8;

    public function toPersian(): string
    {
        return match ($this) {
            self::Online => 'آنلاین',
            self::Offline => 'ویدیویی',
            self::Webinar => 'وبینار',
            self::Onsite => 'حضوری',
            self::Conference => 'همایش',
            self::DigitalProduct => 'محصول دیجیتال',
            self::Roadmap => 'مسیر یادگیری',
            self::Channel => 'کانال',
//            self::Online => 'آنلاین',
//            self::Offline => 'آفلاین (ویدیویی)',
//            self::Webinar => 'وبینار (لایو)',
//            self::Onsite => 'حضوری',
//            self::Conference => 'همایش',
//            self::DigitalProduct => 'محصول دیجیتال',
//            self::Roadmap => 'مسیر یادگیری',
//            self::Channel => 'کانال',
        };
    }

    public static function migrationComment(): string
    {
        return implode('; ', array_map(fn ($case) => "{$case->value} => {$case->name}", static::cases()));
    }

    public static function listMenuHeader(array $productTypeCounts): array
    {
        $array = [];
        foreach ($productTypeCounts as $type => $count) {
            $type = self::tryFrom($type);
            $array[] = [
                'name' => $type->toPersian(),
                'value' => $type->value,
                'count' => $count,
            ];
        }
        return $array;
    }
}
