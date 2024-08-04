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
            self::Offline => 'آفلاین (ویدیویی)',
            self::Webinar => 'وبینار (لایو)',
            self::Onsite => 'حضوری',
            self::Conference => 'همایش',
            self::DigitalProduct => 'محصول دیجیتال',
            self::Roadmap => 'مسیر یادگیری',
            self::Channel => 'کانال',
        };
    }

    public static function migrationComment(): string
    {
        return implode('; ', array_map(fn($case) => "{$case->value} => {$case->name}", static::cases()));
    }

    public static function listMenuHeader(array $productTypeCounts): array
    {
        $otherCount = 0;
        foreach ($productTypeCounts as $key => $count) {
            if (in_array($key, [
                self::DigitalProduct->name,
                self::Roadmap->name,
                self::Channel->name
            ])) {
                $otherCount += $count;
            }
        }
        return [
            [
                'name_en' => self::Offline->name,
                'name_fa' => 'ویدئویی',
                'value' => self::Offline->value,
            ],
            [
                'name_en' => self::Online->name,
                'name_fa' => 'آنلاین',
                'value' => self::Online->value,
            ],
            [
                'name_en' => self::Onsite->name,
                'name_fa' => 'حضوری',
                'value' => self::Onsite->value,
            ],
            [
                'name_en' => self::Webinar->name,
                'name_fa' => 'وبینار',
                'value' => self::Webinar->value,
            ],
            [
                'name_en' => self::Conference->name,
                'name_fa' => 'همایش',
                'value' => self::Conference->value,
            ],
            [
                'name_en' => 'other',
                'name_fa' => 'سایر',
                'value' => 'other',
                'count' => $otherCount,
                "children" => [
                    [
                        'name_en' => self::DigitalProduct->name,
                        'name_fa' => 'محصول دیجیتال',
                        'value' => self::DigitalProduct->value,
                    ],
                    [
                        'name_en' => self::Roadmap->name,
                        'name_fa' => 'مسیر یادگیری',
                        'value' => self::Roadmap->value,
                    ],
                    [
                        'name_en' => self::Channel->name,
                        'name_fa' => 'کانال',
                        'value' => self::Channel->value,
                    ]
                ]
            ],
        ];
    }

    public static function listMenuAdd(): array
    {
        $menus = self::listMenuHeader([]);
        foreach ($menus as $index => $item) {
            if ($item['name_en'] === 'other') {
                $children = $item['children'];
                array_splice($menus, $index, 1); // Remove 'other' item
                array_splice($menus, $index, 0, $children); // Insert children at the position of 'other'
                break;
            }
        }
        return $menus;
    }
}
