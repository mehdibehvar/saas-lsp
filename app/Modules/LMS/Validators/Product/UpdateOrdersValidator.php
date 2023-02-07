<?php

namespace Modules\LMS\Validators\Product;

use Core\Contracts\EntityValidator;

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
