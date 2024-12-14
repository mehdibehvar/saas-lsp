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

namespace App\Modules\SalesFlow\Cart\DTOs;

use App\Models\Contracts\BaseModelContract;
use App\Modules\SalesFlow\Cart\Entities\Cart;
use App\Modules\SalesFlow\Cart\Entities\Coupon;

class CartItemDTO
{
    public function __construct(
        public readonly Cart $cart,
        public readonly BaseModelContract $entity,
        public readonly int $quantity,
        public readonly ?Coupon $coupon = null,
    ) {
    }
}
