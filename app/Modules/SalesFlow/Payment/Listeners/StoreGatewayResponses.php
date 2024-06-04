<?php

namespace App\Modules\SalesFlow\Payment\Listeners;

use App\Modules\SalesFlow\Payment\Events\GatewayResponseReceived;

class StoreGatewayResponses
{
    public function handle(GatewayResponseReceived $event): void
    {
        $payment = $event->payment;
        $responses = $payment->gateway_responses;
        $response = (array)$event->response;

        if (null !== $event->description) {
            $responses[$event->description] = $response;
        } else {
            $responses[] = $response;
        }

        $payment->gateway_responses = $responses;
        $payment->save();
    }
}
