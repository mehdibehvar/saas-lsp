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

    public function isDraft()
    {
        return $this == self::DRAFT;
    }

    public function isPending()
    {
        return $this == self::PENDING;
    }

    public function isExpired()
    {
        return $this == self::EXPIRED;
    }

    public function isPaid()
    {
        return $this == self::PAID;
    }

    public function isFailed()
    {
        return $this == self::FAILED;
    }

    public function isCanceled()
    {
        return $this == self::CANCELED;
    }

    public function isLocked()
    {
        return $this->isCanceled() || $this->isExpired() || $this->isPaid();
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

    public function toClass(): string
    {
        return match ($this) {
            self::PENDING, self::DRAFT => 'text-secondary',
            self::FAILED => 'text-danger',
            self::PAID => 'text-success',
            self::CANCELED, self::EXPIRED => 'text-warning'
        };
    }
}
