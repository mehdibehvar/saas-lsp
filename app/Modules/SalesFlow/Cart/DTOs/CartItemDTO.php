<?php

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
