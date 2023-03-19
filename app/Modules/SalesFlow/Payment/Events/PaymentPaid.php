<?php

namespace App\Modules\SalesFlow\Payment\Events;

use App\Core\General\Contracts\Events\BaseBusinessEvent;
use App\Core\User\Entities\User;
use App\Modules\SalesFlow\Payment\Entities\Payment;

class PaymentPaid extends BaseBusinessEvent
{
    public function __construct(public Payment $payment, public User $user)
    {
    }

    public static function toPersian(): string
    {
        return 'پرداخت موفق';
    }

    public static function entityVarName(): string
    {
        return 'payment';
    }
}
