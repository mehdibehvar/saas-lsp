<?php

namespace App\Modules\LMS\Product\Validators\ProductItem;

use App\Core\General\Contracts\EntityValidator;
use App\Modules\LMS\Product\Enums\ProductItemType;

class AddAssessmentValidator extends EntityValidator
{
    public function rules(): array
    {
        return [
            'type' => 'required|numeric|in:' . ProductItemType::Assessment->value . ',' . ProductItemType::Contest->value . '',
            'title' => 'required|string|min:5',
            'description' => 'nullable|string',
            'certification_items' => 'required|array',
        ];
    }
}
