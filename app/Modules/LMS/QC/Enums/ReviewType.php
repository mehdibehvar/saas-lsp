<?php

namespace App\Modules\LMS\QC\Enums;

use App\Modules\LMS\Product\Entities\Product;
use App\Modules\LMS\Product\Entities\ProductItem;

enum ReviewType: string
{
    case ProductReview = 'product';
    case ItemReview = 'item';

    public function getMorphClass(): string
    {
        return match($this) {
            self::ProductReview => (new Product())->getMorphClass(),
            self::ItemReview => (new ProductItem())->getMorphClass(),
        };
    }
}
