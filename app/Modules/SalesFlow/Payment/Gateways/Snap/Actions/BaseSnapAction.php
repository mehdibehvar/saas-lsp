<?php

namespace App\Modules\SalesFlow\Payment\Gateways\Snap\Actions;

use App\Modules\SalesFlow\Payment\Entities\Gateway;
use App\Modules\SalesFlow\Payment\Gateways\Snap\SnapPay;

class BaseSnapAction
{
    protected function getSettings(Gateway $gateway): array
    {
        $settings = config('payment.drivers.snappay');

        return array_merge($settings, $gateway->auth_info->toArray());
    }

    protected function resolveSnapPay(Gateway $gateway): SnapPay
    {
        return resolve(SnapPay::class, ['settings' => $this->getSettings($gateway)]);
    }

    protected function findSnapPayGateway(): ?Gateway
    {
        return Gateway::query()
            ->where('is_active', '=', true)
            ->where('driver', '=', SnapPay::DRIVER_NAME)
            ->first();
    }

    protected function getHeaders(SnapPay $snapPay, string $contentType = 'application/json'): array
    {
        return [
            'Authorization' => "Bearer {$snapPay->getBearerToken()}",
            'Content-Type' => $contentType,
        ];
    }
}
