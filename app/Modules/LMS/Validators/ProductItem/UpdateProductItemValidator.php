<?php

namespace App\Modules\LMS\Validators\ProductItem;

use App\Core\General\Contracts\EntityValidator;

class UpdateProductItemValidator extends EntityValidator
{
    public function rules(): array
    {
        return [
            'title' => 'required|string',
            'description' => 'required|string',
            'is_demo' => 'required'
        ];
    }
}
