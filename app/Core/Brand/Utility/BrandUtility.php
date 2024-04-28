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

namespace App\Core\Brand\Utility;

use App\Core\Brand\Entities\Brand;
use Illuminate\Support\Str;

class BrandUtility
{
    public static function generateRandomCode(): string
    {
        $code  = Str::lower(Str::random(5));
        $brand = Brand::where('unique_code', $code)->first();
        if (null !==$brand) {
            self::generateRandomCode();
        }

        return $code;
    }
}
