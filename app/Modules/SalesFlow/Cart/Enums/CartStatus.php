<?php

declare(strict_types = 1);

/*
 * This file is part of the LSP API and Panels projects
 *
 * Copyright (c) >= 2023 LSP
 *
 * file that was distributed with this source code.
 *
 * Feel free to edit as you please, and have fun.
 * Please follow OOP, SOLID and linux philosophy in development and becarefull about anti-patterns
 *
 * @CTO Mehrdad Dadkhah <dadkhah.ir@gmail.com>
 */

namespace App\Modules\SalesFlow\Cart\Enums;

enum CartStatus: string
{
    case DRAFT    = 'draft';
    case PENDING  = 'pending';
    case PAID     = 'paid';
    case CANCELED = 'canceled';

    public function isDraft(): bool
    {
        return self::DRAFT === $this;
    }

    public function isPending(): bool
    {
        return self::PENDING === $this;
    }

    public function isPaid(): bool
    {
        return self::PAID === $this;
    }

    public function isCanceled(): bool
    {
        return self::CANCELED === $this;
    }

    public function toPersian(): string
    {
        return match ($this) {
            self::DRAFT    => 'سبد',
            self::PENDING  => 'در انتظار',
            self::PAID     => 'پرداخت شده',
            self::CANCELED => 'کنسل شده',
        };
    }

    public function toClass(): string
    {
        return match ($this) {
            self::DRAFT    => 'text-secondary',
            self::PENDING  => 'text-warning',
            self::PAID     => 'text-success',
            self::CANCELED => 'text-danger',
        };
    }
}
