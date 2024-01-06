<?php

declare(strict_types=1);

namespace App\Modules\SalesFlow\Payment\Services\PayFlow;

use App\Modules\SalesFlow\Cart\Entities\Cart;
use App\Modules\SalesFlow\Payment\Entities\Gateway;
use App\Modules\SalesFlow\Payment\Entities\Payment;
use App\Modules\SalesFlow\Payment\Enums\PaymentSourceDevice;
use App\Modules\SalesFlow\Payment\Enums\PaymentStatus;
use App\Modules\SalesFlow\Payment\Exceptions\Business\CartException;
use App\Modules\SalesFlow\Utilities\RequestUserAgent;

class PayFlowStarter
{
    public function __construct(
        private Cart $cart
    ) {
    }

    /**
     * @throws CartException
     */
    public function init(string $ip, string $redirectUrl, string $gatewayName = null): Payment
    {
        $this->cart->pending()->save();
        $gateway = Gateway::getCurrent($gatewayName);

        return $this->createPayment($gateway, $ip, $redirectUrl);
    }

    private function createPayment(Gateway $gateway, string $ip, ?string $redirectUrl): Payment
    {
        return Payment::query()
            ->updateOrCreate([
                'cart_id' => $this->cart->id,
                'gateway_id' => $gateway->id,
                'amount' => $this->cart->final_price,
                'status' => PaymentStatus::UNPAID->value,
            ], [
                'ip' => $ip,
                'redirect_url' => $redirectUrl,
                'source_device' => RequestUserAgent::isMobile() ? PaymentSourceDevice::APP : PaymentSourceDevice::WEB,
            ]);
    }
}
