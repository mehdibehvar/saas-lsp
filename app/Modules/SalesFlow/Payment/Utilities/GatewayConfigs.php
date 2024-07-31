<?php

namespace App\Modules\SalesFlow\Payment\Utilities;

use App\Modules\SalesFlow\Payment\Entities\Gateway;

class GatewayConfigs
{
    public static function getStatuses(Gateway $gateway): array
    {
        return config("payment.drivers.{$gateway->driver}.statuses", []);
    }

    public static function getRetryStatusesForVerify(Gateway $gateway): array
    {
        return config("payment.drivers.{$gateway->driver}.retryStatusesForVerify", []);
    }

    public static function isInstallmentPaymentAvailable(Gateway $gateway): bool
    {
        return (bool) $gateway->auth_info->get('isInstallmentPaymentAvailable', false);
    }

    public static function isDiscountAvailable(Gateway $gateway): bool
    {
        return (bool) $gateway->auth_info->get('isDiscountAvailable', false);
    }

    public static function getFeePercentage(Gateway $gateway): float
    {
        return $gateway->auth_info->get('feePercentage', 0);
    }
}
