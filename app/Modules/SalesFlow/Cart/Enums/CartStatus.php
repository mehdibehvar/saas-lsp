<?php

declare(strict_types=1);

namespace App\Modules\SalesFlow\Cart\Enums;

enum CartStatus: string
{
    case DRAFT = 'draft';
    case PENDING = 'pending';
    case PAID = 'paid';

    public function isDraft(): bool
    {
        return $this === self::DRAFT;
    }

    public function isPending(): bool
    {
        return $this === self::PENDING;
    }

    public function isPaid(): bool
    {
        return $this === self::PAID;
    }

    public function toPersian(): string
    {
        return match ($this) {
            self::DRAFT => 'سبد',
            self::PENDING => 'در انتظار',
            self::PAID => 'پرداخت شده',
        };
    }

    public function toClass(): string
    {
        return match ($this) {
            self::DRAFT => 'text-secondary',
            self::PENDING => 'text-warning',
            self::PAID => 'text-success',
        };
    }
}
