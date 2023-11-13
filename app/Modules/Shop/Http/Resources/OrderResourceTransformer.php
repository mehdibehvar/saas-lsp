<?php

namespace App\Modules\Shop\Http\Resources;

use App\Core\Location\Utilities\Address;
use App\Http\Resources\BaseResourceTransformer;
use App\Modules\SalesFlow\Cart\Http\Resources\CartResourceTransformer;

class OrderResourceTransformer extends BaseResourceTransformer
{
    public function toArray($request): array
    {
        return [
            'id' => $this->id,
            'status' => $this->status,
            'payment_status' => $this->payment_status,
            'shipment_method' => $this->shipment_method,
            'code' => $this->code,
            'pay_amount' => $this->pay_amount,
            'shipment_tracking_code' => $this->shipment_tracking_code,
            'current_status_id' => $this->current_status_id,
            'address' => $this->address ? Address::toString($this->address) : '-',
            'user' => $this->user,
            'cart' => CartResourceTransformer::create($request, $this->cart),
            'payment' => $this->payment,
        ];
    }
}
