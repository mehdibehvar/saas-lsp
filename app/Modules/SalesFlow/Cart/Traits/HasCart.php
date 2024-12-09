<?php

namespace App\Modules\SalesFlow\Cart\Traits;

use App\Modules\SalesFlow\Cart\Entities\Cart;
use App\Modules\SalesFlow\Cart\Enums\CartStatus;
use Illuminate\Database\Eloquent\Relations\HasMany;

/**
 * @property-read Cart[] $carts
 */
trait HasCart
{
    public function carts(): HasMany
    {
        return $this->hasMany(Cart::class, 'user_id');
    }

    public function currentCart(): ?Cart
    {
        return $this->carts
            ->whereIn('status', [CartStatus::PENDING, CartStatus::DRAFT])
            ->first()
        ;
    }
}
