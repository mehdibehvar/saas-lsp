<?php

namespace App\Modules\LMS\QC\Enums;

enum ReviewStatus: int
{
    case Pending = 0;
    case PublicReview = 1;
    case PrivateReview = 2;

    public function toPersian(): string
    {
        return match ($this) {
            self::Pending => 'منتظر بررسی',
            self::PublicReview => 'عمومی - تایید شده',
            self::PrivateReview => 'خصوصی - غیر قابل نمایش',
        };
    }

    public function cssClasses(): string
    {
        return match ($this) {
            self::Pending => 'text-primary',
            self::PublicReview => 'text-success',
            self::PrivateReview => 'text-danger',
        };
    }
}
