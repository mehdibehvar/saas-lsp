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

namespace App\Modules\SalesFlow\Cart\Exceptions\Business;

use App\Exceptions\BusinessException;

class CouponException extends BusinessException
{
    private const VALUE_LESS_THAN_ZERO = 'مبلغ یا درصد کدتخفیف نباید کمتر از صفر باشد.';
    private const PERCENTAGE_VALUE_EXCEEDS_HUNDRED = 'درصد کدتخفیف نباید بیشتر از صد باشد.';

    public static function valueLessThanZero(): self
    {
        return new self(self::VALUE_LESS_THAN_ZERO);
    }

    public static function percentageValueExceedsHundred(): self
    {
        return new self(self::PERCENTAGE_VALUE_EXCEEDS_HUNDRED);
    }
}
