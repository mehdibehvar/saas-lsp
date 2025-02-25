<?php

namespace App\Modules\SalesFlow\Cart\Services\ApplyCouponConditions;

use App\Core\User\Entities\User;
use App\Modules\SalesFlow\Cart\Entities\Coupon;

class CheckApplyCouponDTO
{
    public Coupon $coupon;

    public function __construct(
        public string $label,
        public int $totalPrice,
        public array $entities,
        public ?User $user = null,
        public ?int $cartUserId = null,
    ) {
    }
}