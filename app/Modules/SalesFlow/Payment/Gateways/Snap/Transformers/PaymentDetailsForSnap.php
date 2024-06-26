<?php

namespace App\Modules\SalesFlow\Payment\Gateways\Snap\Transformers;

use App\Http\Resources\BaseResourceTransformer;
use App\Modules\SalesFlow\Payment\Entities\Payment;

/**
 * @property-read Payment $resource
 */
class PaymentDetailsForSnap extends BaseResourceTransformer
{
    public function transform(): array
    {
        $user = $this->resource->cart->user;
        $mobile = $user->mobile;
        $mobile = ltrim($mobile, 0);

        return [
            'cartList' => [
                (array)CartDetailsForSnap::make($this->request, $this->resource->cart)
            ],
            // Convert to rial
            'amount' => $this->resource->cart->final_price * 10,
            'discountAmount' => $this->resource->cart->discount_amount * 10,
            'externalSourceAmount' => 0,
            'mobile' => "+98{$mobile}",
            'transactionId' => "{$this->resource->id}{$this->resource->try_count}",
        ];
    }
}
