<?php

namespace App\Modules\SalesFlow\Cart\Validators;

use App\Core\General\Contracts\EntityValidator;
use App\Core\Platform\EntitiesMap\Entities\EntitiesMap;

class AddToCartValidator extends EntityValidator
{
    public function rules(): array
    {
        $entity_type = $this->get('entity_type');

        return [
            'entity_type' => 'required|string|in:'.implode(',', EntitiesMap::allTableName()),
            'entity_id' => "required|numeric|exists:$entity_type,id",
            'variant_type' => 'nullable|string|in:shop_product_variants',
            'variant_id' => "nullable|numeric|exists:shop_product_variants,id",
            'coupon' => 'nullable|string|exists:salesflow_coupons,label',
            'quantity' => 'nullable|numeric',
            'additive' => 'nullable|array',
        ];
    }
}
