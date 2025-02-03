<?php

namespace App\Modules\SalesFlow\Receivable\Events;

use App\Core\User\Entities\User;
use App\Modules\SalesFlow\Cart\Entities\Cart;

class ProformaApproved extends BaseReceivableEvent
{
    public function __construct(
        public readonly Cart $proforma,
        public readonly User $user,
    ) {
    }

    public static function toPersian(): string
    {
        return 'تایید پیش فاکتور';
    }

    public static function entityVarName(): string
    {
        return 'proforma';
    }
}
