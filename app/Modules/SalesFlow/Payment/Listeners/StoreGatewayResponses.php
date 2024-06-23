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

namespace App\Modules\SalesFlow\Payment\Listeners;

use App\Modules\SalesFlow\Payment\Events\GatewayResponseReceived;

class StoreGatewayResponses
{
    public function handle(GatewayResponseReceived $event): void
    {
        $payment   = $event->payment;
        $responses = $payment->gateway_responses;
        $response  = (array) $event->response;

        if (null === $event->description) {
            $responses[]                = $response;
            $payment->gateway_responses = $responses;
            $payment->save();

            return;
        }

        $responses[$event->description] = $response;
        $payment->gateway_responses     = $responses;
        $payment->save();
    }
}
