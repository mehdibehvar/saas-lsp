<?php

namespace App\Modules\SalesFlow\Payment\Listeners;

use App\Modules\SalesFlow\Payment\Events\GatewayResponseReceived;

class StoreGatewayResponses
{
    public function handle(GatewayResponseReceived $event): void
    {
        $event->payment
            ->addGatewayResponse($event->response, $event->description)
            ->save();
    }
}
