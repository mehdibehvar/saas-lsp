<?php

namespace App\Modules\SalesFlow\Payment\Events;

use App\Modules\SalesFlow\Payment\Entities\Payment;

class GatewayResponseReceived
{
    public function __construct(
        public Payment      $payment,
        public array|object $response,
        public ?string      $description = null
    ) {
    }
}
