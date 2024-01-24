<?php

namespace App\Modules\SalesFlow\Cart\Http\Resources;

use App\Http\Resources\BaseResourceTransformer;

class CartItemResourceTransformer extends BaseResourceTransformer
{
    public function transform(): array
    {
        if ($this->entity_type === 'shop_products') {
            $entityTitle = $this->entity->title_fa ?? '';
        } elseif ($this->entity_type === 'lms_products') {
            $entityTitle = $this->entity->title;
        } else {
            $entityTitle = $this->entity->name_fa;
        }
        return [
            'id' => $this->id,
            'entity_title' => $entityTitle,
            'price' => $this->price,
            'final_price' => $this->final_price,
            'total_price' => $this->final_price * $this->quantity,
            'quantity' => $this->quantity,
            'entity_type' => $this->entity_type,
            'entity_id' => $this->entity_id,
            'coupon' => $this->resource->relationLoaded('coupon') && ! empty($this->coupon) ? [
                'id' => $this->coupon->id,
                'label' => $this->coupon->label,
            ] : null,
        ];
    }
}
