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

namespace App\Modules\Portfolio\Exceptions\Business;

use App\Core\General\Contracts\Exceptions\BusinessException;

class PortfolioApplicationException extends BusinessException
{
    private const PORTFOLIO_NOT_FOUND = 'پروژه پیدا نشد';
    private const GALLERY_ITEM_EXTENSION_IS_NOT_VALID = 'فایل بارگذار شده معتبر نمیباشد';
    public static function portfolioNotFound(): self
    {
        return new self(self::PORTFOLIO_NOT_FOUND);
    }

    public static function galleryItemExtensionIsNotValid(): self
    {
        return new self(self::GALLERY_ITEM_EXTENSION_IS_NOT_VALID);
    }
}
