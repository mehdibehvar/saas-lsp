<?php

namespace App\Core\Attribute\Validators;

use App\Core\General\Contracts\EntityValidator;

class CreateOrUpdateAttributeValueValidator extends EntityValidator
{
    public function rules(): array
    {
        return [
            'attribute_id' => 'required|exists:core_attributes,id',
            'value_fa' => 'required|string|max:100',
            'value_en' => 'nullable|string|max:100',
            'color_code' => 'nullable|string|max:100',
            'class_icon' => 'nullable|string|max:100',
        ];
    }
}
