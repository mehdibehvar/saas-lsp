<?php

namespace Validators\Product;

use App\Core\General\Contracts\EntityValidator;

class UpdateOrdersValidator extends EntityValidator
{
    public function rules(): array
    {
        return [
            'items' => 'required|array',
            'item_id' => 'nullable|numeric',
            'new_chapter_id' => 'nullable|numeric',
        ];
    }
}
