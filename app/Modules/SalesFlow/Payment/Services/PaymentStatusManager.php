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

use App\Modules\SalesFlow\Payment\Entities\Payment;
use App\Modules\SalesFlow\Payment\Enums\PaymentStatus;
use App\Modules\SalesFlow\Payment\Exceptions\Business\PaymentException;

class PaymentStatusManager
{
    public function __construct(
        private Payment $payment,
    ) {
    }

    /**
     * @throws PaymentException
     */
    public function paid(): Payment
    {
        if ($this->payment->status->isPaid()) {
            throw PaymentException::paymentHasAlreadyPaid();
        }

        $this->payment->status = PaymentStatus::PAID;

        return $this->payment;
    }

    /**
     * @throws PaymentException
     */
    public function failed(): Payment
    {
        if ($this->payment->status->isPaid()) {
            throw PaymentException::paymentHasAlreadyPaid();
        }

        $this->payment->status = PaymentStatus::PAID;

        return $this->payment;
    }
}
