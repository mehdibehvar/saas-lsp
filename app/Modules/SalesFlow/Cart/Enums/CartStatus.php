<?php

namespace App\Modules\SalesFlow\Cart\Enums;

enum CartStatus: string
{
    case DRAFT = 'draft';
    case PENDING = 'pending';
    case EXPIRED = 'expired';
    case PAID = 'paid';
    case FAILED = 'failed';
    case CANCELED = 'canceled';

    public function is($status)
    {
        return $this == $status;
    }

    public function toPersian(): string
    {
        return match ($this) {
            self::DRAFT => 'سبد',
            self::PENDING => 'در انتظار',
            self::FAILED => 'پرداخت ناموفق',
            self::PAID => 'پرداخت شده',
            self::CANCELED => 'لغو شده',
            self::EXPIRED => 'منقضی شده'
        };
    }
}
