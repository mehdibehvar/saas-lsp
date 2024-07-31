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

namespace App\Modules\SalesFlow\Payment\Services;

use App\Modules\SalesFlow\Cart\Entities\Cart;
use App\Modules\SalesFlow\Cart\Enums\CartStatus;
use App\Modules\SalesFlow\Payment\Exceptions\Business\CartException;

class CartStatusManager
{
    public function __construct(
        private Cart $cart
    ) {
    }

    /**
     * @throws CartException
     */
    public function pending(): Cart
    {
        if ($this->cart->status->isPaid()) {
            throw CartException::cartHasAlreadyPaid();
        }

        $this->cart->status = CartStatus::PENDING;

        return $this->cart;
    }

    /**
     * @throws CartException
     */
    public function paid(): Cart
    {
        if ($this->cart->status->isPaid()) {
            throw CartException::cartHasAlreadyPaid();
        }

        $this->cart->status = CartStatus::PAID;

        return $this->cart;
    }

    /**
     * @throws CartException
     */
    public function drafted(): Cart
    {
        if ($this->cart->status->isPaid()) {
            throw CartException::cartHasAlreadyPaid();
        }

        $this->cart->status = CartStatus::DRAFT;

        return $this->cart;
    }
}
