<?php

namespace App\Modules\LMS\Product\Validators\ProductItem;

use App\Core\General\Contracts\EntityValidator;

class UpdateProductItemValidator extends EntityValidator
{
    public function rules(): array
    {
        return [
            'title' => 'required|string',
            'description' => 'nullable|string',
            'is_demo' => 'required'
        ];
    }
}
