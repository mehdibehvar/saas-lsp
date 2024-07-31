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

namespace App\Modules\SalesFlow\Payment\Services\PayFlow;

use App\Modules\SalesFlow\Cart\Entities\Cart;
use App\Modules\SalesFlow\Payment\Entities\Gateway;
use App\Modules\SalesFlow\Payment\Entities\Payment;
use App\Modules\SalesFlow\Payment\Enums\PaymentSourceDevice;
use App\Modules\SalesFlow\Payment\Enums\PaymentStatus;
use App\Modules\SalesFlow\Payment\Exceptions\Business\CartException;
use App\Modules\SalesFlow\Payment\Services\CartStatusManager;
use App\Modules\SalesFlow\Utilities\RequestUserAgent;

class PayFlowStarter
{
    public function __construct(
        private readonly Cart $cart,
        private readonly Gateway $gateway,
    ) {
    }

    /**
     * @throws CartException
     */
    public function init(string $userIp, string $redirectUrl): Payment
    {
        resolve(CartStatusManager::class, [
            'cart' => $this->cart,
        ])
            ->pending()
            ->save()
        ;

        return $this->createPayment($userIp, $redirectUrl);
    }

    private function createPayment(string $userIp, ?string $redirectUrl): Payment
    {
        return Payment::query()
            ->updateOrCreate([
                'cart_id'        => $this->cart->id,
                'gateway_id'     => $this->gateway->id,
                'amount'         => $this->cart->final_price,
                'status'         => PaymentStatus::UNPAID->value,
                'transaction_id' => null,
            ], [
                'ip'            => $userIp,
                'redirect_url'  => $redirectUrl,
                'source_device' => RequestUserAgent::isMobile() ? PaymentSourceDevice::APP : PaymentSourceDevice::WEB,
            ])
        ;
    }
}
