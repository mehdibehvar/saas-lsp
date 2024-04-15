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

namespace App\Core\Brand\Observers;

use App\Core\Brand\Entities\Brand;
use App\Core\Brand\Utility\BrandUtility;
use App\Modules\Shop\Entities\Order;
use App\Modules\Shop\Utility\OrderUtility;

class BrandObserver
{
    public function creating(Brand $brand): void
    {
        $brand->unique_code = BrandUtility::generateRandomCode();
    }
}
