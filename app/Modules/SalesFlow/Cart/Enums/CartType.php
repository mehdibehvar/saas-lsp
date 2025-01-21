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

enum CartType: int
{
    case CART     = 1;
    case PROFORMA = 2;
    case INVOICE  = 3;

    public function isCart(): bool
    {
        return $this === self::CART;
    }

    public function isProforma(): bool
    {
        return $this === self::PROFORMA;
    }

    public function isInvoice(): bool
    {
        return $this === self::INVOICE;
    }

    public function toPersian(): string
    {
        return match($this) {
            self::CART => 'سبد',
            self::PROFORMA => 'پیش فاکتور',
            self::INVOICE => 'فاکتور',
        };
    }
}
