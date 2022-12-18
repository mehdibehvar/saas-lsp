<?php


namespace App\Modules\Product\Models\Review;


use App\Core\EnumCast;
use App\Modules\Product\Models\Review\ReviewType;

class ReviewTypeCast extends EnumCast
{

    protected function get_enum_class(): string
    {
        return ReviewType::class;
    }
}