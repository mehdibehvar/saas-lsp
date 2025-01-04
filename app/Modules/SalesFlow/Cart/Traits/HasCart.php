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

namespace App\Modules\SalesFlow\Cart\Traits;

use App\Modules\SalesFlow\Cart\Entities\Cart;
use App\Modules\SalesFlow\Cart\Enums\CartStatus;
use Illuminate\Database\Eloquent\Relations\HasMany;

/**
 * @property Cart[] $carts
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
