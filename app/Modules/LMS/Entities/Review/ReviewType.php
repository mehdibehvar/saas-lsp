<?php


namespace App\Modules\Product\Models\Review;


use App\Core\Enum;
use App\Modules\Product\Casts\ProductTypeCast;

/**
 * @method static static PRODUCT_REVIEW()
 * @method static static ITEM_REVIEW()
 */

class ReviewType extends Enum
{
   private const PRODUCT_REVIEW = 'product';
   private const ITEM_REVIEW = 'item';

    public static function castUsing(array $arguments): string
    {
        return ReviewTypeCast::class;
    }
}