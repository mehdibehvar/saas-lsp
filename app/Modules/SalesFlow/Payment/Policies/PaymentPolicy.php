<?php

namespace App\Modules\SalesFlow\Payment\Policies;

use App\Core\User\Contracts\Policy;

class PaymentPolicy extends Policy
{
    protected string $module = 'payment';
}
