<?php


namespace App\Modules\Product\Models\Product;


use App\Core\Enum;
use App\Modules\Product\Casts\ProductTypeCast;

/**
 * @method static static EXPERT_COURSE()
 * @method static static WEBINAR()
 * @method static static LIVE()
 * @method static static ASSESSMENT()
 * @method static static CONTEST()
 * @method static static MINI_COURSE()
 * @method static static CHANNEL()
 */
class ProductType extends Enum
{
   private const EXPERT_COURSE = 1;
   private const WEBINAR =2;
   private const LIVE = 3;
   private const ASSESSMENT = 4;
   private const CONTEST = 5;
   private const MINI_COURSE = 6;
   private const CHANNEL = 7;

    public static function castUsing(array $arguments): string
    {
        return ProductTypeCast::class;
    }
}