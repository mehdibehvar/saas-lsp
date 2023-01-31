<?php

namespace Modules\LMS\Validators\Product;

use Core\Contracts\EntityValidator;

class UpdateOrdersValidator extends EntityValidator
{
    public function rules(): array
    {
        return [
            'product_id' => 'required|numeric|exists:products,id',
            'items' => 'required|array',
            'item_id' => 'nullable|numeric',
            'new_chapter_id' => 'nullable|numeric',
        ];
    }
}
