<?php

namespace App\Modules\SalesFlow\Payment\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;
use Illuminate\Http\Request;

class PaymentResource extends JsonResource
{
    public function toArray($request): array
    {
        return [
            'id' => $this->id,
            'status' => $this->status,
            'updated_at' => $this->updated_at,
            'cart_id' => $this->cart_id,
        ];
    }
}
