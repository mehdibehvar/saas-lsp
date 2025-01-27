<?php

namespace App\Modules\SalesFlow\Receivable\Events;

use App\Core\User\Entities\User;
use App\Modules\SalesFlow\Cart\Entities\Cart;

class InvoiceInstallmentsTotallyPaid extends BaseReceivableEvent
{
    public function __construct(
        public readonly Cart $invoice,
        public readonly User $user,
    ) {
    }

    public static function toPersian(): string
    {
        return 'تسویه فاکتور پرداخت';
    }

    public static function entityVarName(): string
    {
        return 'invoice';
    }
}
