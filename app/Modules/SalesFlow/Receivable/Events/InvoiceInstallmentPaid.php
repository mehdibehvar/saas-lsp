<?php

namespace App\Modules\SalesFlow\Receivable\Events;

use App\Core\User\Entities\User;
use App\Modules\SalesFlow\Cart\Entities\Cart;
use App\Modules\SalesFlow\Payment\Entities\Payment;

class InvoiceInstallmentPaid extends BaseReceivableEvent
{
    public function __construct(
        public readonly Cart $invoice,
        public readonly Payment $payment,
        public readonly User $user,
    ) {
    }

    public static function toPersian(): string
    {
        return 'پرداخت قسط فاکتور';
    }

    public static function entityVarName(): string
    {
        return 'invoice';
    }

    public static function customVariables(): array
    {
        return array_merge(
            parent::customVariables(),
            [
                '#payment.transaction_id#' => function (self $event) {
                    return $event->payment->transaction_id;
                },
            ]
        );
    }
}
