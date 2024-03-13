<?php

namespace App\Modules\SalesFlow\Payment\Gateways\Snap\Exceptions;

use Shetabit\Multipay\Exceptions\PurchaseFailedException;

class SnapPayException extends PurchaseFailedException
{
    public static function failedResponse(string $message)
    {
        return new self($message);
    }
}
