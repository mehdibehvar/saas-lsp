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

namespace App\Core\Brand\Exceptions\Business;

use App\Core\General\Contracts\Exceptions\BusinessException;

class BrandApplicationException extends BusinessException
{
    private const BRAND_NOT_FOUND = 'برند پیدا نشد';

    private const ONLY_ONE_BRAND_CAN_BE_MAIN = 'تنها یک برند میتواند برند اصلی باشد';

    private const BRAND_SLUG_EXISTS = 'برند با این اسلاگ وجود دارد';

    private const BRAND_WITH_SAME_ORDER_EXISTS = 'ترتیب قرار گیری تکراری است';

    private const USER_ID_IS_REQUIRED = 'آیدی کاربر اجباری است';

    private const BRAND_INFOS_WITH_DUPLICATE_ORDERS_ARE_NOT_ALLOWED = 'اطلاعات برند نباید ترتیب قرارگیری یکسان داشته باشند';

    public static function brandNotFound(): self
    {
        return new self(self::BRAND_NOT_FOUND);
    }

    public static function onlyOneBrandCanBeMain(): self
    {
        return new self(self::ONLY_ONE_BRAND_CAN_BE_MAIN);
    }

    public static function brandSlugExists(): self
    {
        return new self(self::BRAND_SLUG_EXISTS);
    }

    public static function brandWithSameOrderExists(): self
    {
        return new self(self::BRAND_WITH_SAME_ORDER_EXISTS);
    }

    public static function userIdIsRequired(): self
    {
        return new self(self::USER_ID_IS_REQUIRED);
    }

    public static function brandInfosWithDuplicateOrdersAreNotAllowed(): self
    {
        return new self(self::BRAND_INFOS_WITH_DUPLICATE_ORDERS_ARE_NOT_ALLOWED);
    }
}
