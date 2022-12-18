<?php

namespace App\Modules\Product\Models\Product;


use App\Core\Enum;
use App\Modules\Product\Casts\ProductAccessTypeCast;
/**
 * @method static static SUBSCRIBER()
 * @method static static PRIVATE()
 * @method static static ORGANIZATION()
 * @method static static INTERVIEW()
 */
class ProductAccessType extends Enum
{
    private const SUBSCRIBER = 1;
    private const PRIVATE = 2;
    private const ORGANIZATION = 3;
    private const INTERVIEW = 4;

    public static function castUsing(array $arguments):string
    {
        return ProductAccessTypeCast::class;
    }
}