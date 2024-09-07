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

namespace App\Core\Attribute\Enums;

use App\Core\General\Contracts\EnumHasPersianListTrait;

enum AttributeEntity: string
{
    use EnumHasPersianListTrait;

    case ShopProduct = 'shop_product';
    case RsFile      = 'rs_file';
    case CmsPost     = 'cms_post';
    case Portfolio   = 'portfolio';

    public function toPersian()
    {
        return match ($this) {
            self::ShopProduct => 'محصول فروشگاهی',
            self::RsFile      => 'فایل املاک',
            self::CmsPost     => 'مقالات',
            self::Portfolio   => 'پورتفولیو',
        };
    }
}
