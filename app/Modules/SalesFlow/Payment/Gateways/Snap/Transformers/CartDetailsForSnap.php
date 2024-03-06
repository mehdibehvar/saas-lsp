<?php

namespace App\Modules\SalesFlow\Payment\Gateways\Snap\Transformers;

use App\Http\Resources\BaseResourceTransformer;
use App\Modules\SalesFlow\Cart\Entities\Cart;

/**
 * @property-read Cart $resource
 */
class CartDetailsForSnap extends BaseResourceTransformer
{
    public function transform(): array
    {
        $cartItems = CartItemsDetailsForSnap::collection($this->request, $this->resource->items)->toArray();
        $cartItems = array_map(
            function ($item) {
                return (array)$item;
            },
            $cartItems
        );

        return [
            'cartId' => $this->resource->id,
            'isShipmentIncluded' => false,
            'isTaxIncluded' => false,
            'shippingAmount' => 0,
            'taxAmount' => 0,
            // Convert to rial
            'totalAmount' => $this->resource->final_price * 10,
            'cartItems' => $cartItems,
        ];
    }
}
