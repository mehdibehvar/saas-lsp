<?php

namespace App\Core\General\Enums;

use App\Modules\LMS\Product\Entities\Product;
use App\Modules\LMS\Product\Entities\ProductItem;
use App\Modules\LMS\Product\Enums\ProductItemType;

enum EntityType: string
{
    case PRODUCT = 'product';
    case PRODUCT_ITEM = 'product_item';
    case CHAPTER = 'chapter';

    public function getNamespace()
    {
        return match ($this) {
            self::PRODUCT => Product::class,
            self::CHAPTER, self::PRODUCT_ITEM => ProductItem::class,
        };
    }

    public function getInputs($name = null)
    {
        return match ($this) {
            self::PRODUCT => [
                [
                    'input_type' => 'select',
                    'label' => 'انتخاب محصول',
                    'name' => $name ?? self::PRODUCT->value,
                    'choices' => Product::query()->pluck('title', 'id')->toArray(),
                ]
            ],
            self::PRODUCT_ITEM => [
                [
                    'input_type' => 'select',
                    'label' => 'انتخاب آیتم محصول',
                    'name' => $name ?? self::PRODUCT->value,
                    'choices' => ProductItem::query()->pluck('title', 'id')->toArray(),
                ]
            ],
            self::CHAPTER => [
                [
                    'input_type' => 'select',
                    'label' => 'انتخاب سرفصل',
                    'name' => $name ?? self::PRODUCT->value,
                    'choices' => ProductItem::query()
                        ->where('type', '=', ProductItemType::Chapter->value)
                        ->pluck('title', 'id')->toArray(),
                ]
            ],
        };
    }

    public static function find($type)
    {
        foreach (self::cases() as $case) {
            if ($case->value == $type) {
                return $case;
            }
        }
    }

    public static function findByNamespace($namespace)
    {
        foreach (self::cases() as $case) {
            if ($case->getNamespace() == $namespace) {
                return $case;
            }
        }
    }
}
