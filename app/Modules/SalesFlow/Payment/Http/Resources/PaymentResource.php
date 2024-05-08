<?php

declare(strict_types=1);

namespace App\Modules\SalesFlow\Payment\Http\Resources;

use App\Modules\SalesFlow\Payment\Entities\Payment;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * @property-read Payment $resource
 */
class PaymentResource extends JsonResource
{
    public function toArray($request): array
    {
        return [
            'id' => $this->resource->id,
            'status' => $this->resource->status,
            'updated_at' => $this->resource->updated_at,
            'cart_id' => $this->resource->cart_id,
            'isQuickPay' => $this->resource->cart->hidden,
            'gateway_id' => $this->resource->gateway_id,
        ];
    }
}
