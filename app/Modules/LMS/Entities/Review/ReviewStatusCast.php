<?php

namespace App\Modules\Product\Models\Review;

use App\Core\EnumCast;
use App\Modules\Product\Models\Review\ReviewStatus;

class ReviewStatusCast extends EnumCast
{

    protected function get_enum_class(): string
    {
        return ReviewStatus::class;
    }
}