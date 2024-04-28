<?php

namespace App\Modules\SalesFlow\Cart\Http\Resources;

use App\Http\Resources\BaseResourceTransformer;

class CartResourceTransformer extends BaseResourceTransformer
{
    public function transform(): array
    {
        return [
            'id' => $this->id,
            'total_price' => $this->total_price,
            'final_price' => $this->final_price,
            'status' => $this->status,
            'hidden' => $this->hidden,
            'created_at' => $this->created_at,
            'items' => CartItemResourceTransformer::collection($this->request, $this->items),
            'user' => $this->resource->relationLoaded('user') ? $this->user : null,
            'payments' => $this->resource->relationLoaded('payments') ? $this->payments : null,
        ];
    }
}
