<?php

namespace App\Modules\SalesFlow\Payment\Gateways\Snap\Transformers;

use App\Http\Resources\BaseResourceTransformer;
use App\Modules\SalesFlow\Cart\Entities\CartItem;

/**
 * @property-read CartItem $resource
 */
class CartItemsDetailsForSnap extends BaseResourceTransformer
{
    public function transform(): array
    {
        return [
            'id' => $this->resource->id,
            // Convert to rial
            'amount' => $this->resource->final_price * 10,
            'category' => $this->getEntityTypeToPersian($this->resource->entity_type),
            'count' => $this->resource->quantity,
            'name' => $this->resource->entity_title,
            'commissionType' => config('payment.drivers.snappay.commission_type'),
        ];
    }

    private function getEntityTypeToPersian(string $entityType): string
    {
        return match($entityType) {
            'lms_products' => 'محصولات آموزشی',
            'shop_products' => 'محصولات فرشگاهی',
            'hlms_courses' => 'دروه های آموزشی هاروارد',
        };
    }
}
