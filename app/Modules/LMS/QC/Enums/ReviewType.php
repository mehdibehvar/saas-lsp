<?php

namespace App\Modules\LMS\QC\Enums;

enum ReviewType: string
{
    case ProductReview = 'product';
    case ItemReview = 'item';
}
