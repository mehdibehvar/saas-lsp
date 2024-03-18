<?php

namespace App\Modules\SalesFlow\Cart\Http\Resources;

use App\Http\Resources\BaseResourceTransformer;
use App\Modules\SalesFlow\Cart\Entities\CartItem;

/**
 * @property-read CartItem $resource
 */
class CartItemResourceTransformer extends BaseResourceTransformer
{
    public function transform(): array
    {
        return [
            'id' => $this->resource->id,
            'entity_title' => $this->resource->entity_title,
            'price' => $this->resource->price,
            'final_price' => $this->resource->final_price,
            'total_price' => $this->resource->final_price * $this->resource->quantity,
            'quantity' => $this->resource->quantity,
            'entity_type' => $this->resource->entity_type,
            'entity_id' => $this->resource->entity_id,
            'coupon' => $this->resource->relationLoaded('coupon') && ! empty($this->resource->coupon) ? [
                'id' => $this->resource->coupon->id,
                'label' => $this->resource->coupon->label,
            ] : null,
        ];
    }
}
