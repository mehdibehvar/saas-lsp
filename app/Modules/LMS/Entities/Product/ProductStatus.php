<?php


namespace App\Modules\Product\Models\Product;


use App\Core\Enum;
use App\Modules\Product\Casts\ProductStatusCast;

/**
 * @method static static DRAFT()
 * @method static static PRESALE()
 * @method static static IN_PROGRESS()
 * @method static static COMPLETED()
 * @method static static ARCHIVED()
 */
class ProductStatus extends Enum
{
    private const DRAFT = 1;
    private const PRESALE = 2;
    private const IN_PROGRESS =3;
    private const COMPLETED= 4;
    private const ARCHIVED = 6;

    public static function castUsing(array $arguments): string
    {
       return ProductStatusCast::class;
    }
}