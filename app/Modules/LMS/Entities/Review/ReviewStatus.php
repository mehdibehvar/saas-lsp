<?php

namespace App\Modules\Product\Models\Review;
use App\Core\Enum;
use App\Modules\Product\Casts\ReviewStatusCast;

/**
 * @method static static PENDING()
 * @method static static PUPLIC_REVIEW()
 * @method static static PRIVATE_REVIEW()
 */

class ReviewStatus extends Enum
{
    private const PENDING = 0;
    private const PUPLIC_REVIEW = 1;
    private const PRIVATE_REVIEW = 2;
    
    public static function castUsing(array $arguments):string
    {
        return ReviewStatusCast::class;
    }

    public function toPersian(): string
    {
        return [
            self::PENDING => 'منتظر بررسی',
            self::PUPLIC_REVIEW => 'عمومی - تایید شده',
            self::PRIVATE_REVIEW => 'خصوصی - غیر قابل نمایش',
        ][$this->value];
    }

    public function cssClasses(): string
    {
        return [
            self::PENDING => 'text-primary',
            self::PUPLIC_REVIEW => 'text-success',
            self::PRIVATE_REVIEW => 'text-danger',
        ][$this->value];
    }
}