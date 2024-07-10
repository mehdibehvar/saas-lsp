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

namespace App\Modules\SalesFlow\Payment\Events;

use App\Core\General\Contracts\Events\BaseBusinessEvent;
use App\Core\User\Entities\User;
use App\Modules\SalesFlow\Payment\Entities\Payment;
use App\Modules\SalesFlow\Payment\Exceptions\Business\CartException;

class PaymentFailed extends BaseBusinessEvent
{
    /**
     * @throws CartException
     */
    public function __construct(
        public Payment $payment,
        public User $user
    ) {
    }

    public static function toPersian(): string
    {
        return 'پرداخت ناموفق';
    }

    public static function entityVarName(): string
    {
        return 'payment';
    }
}
