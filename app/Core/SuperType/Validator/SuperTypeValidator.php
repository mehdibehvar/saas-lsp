<?php

namespace App\Core\SuperType\Validator;

use App\Core\General\Contracts\EntityValidator;

class SuperTypeValidator extends EntityValidator
{

    public function rules(): array
    {
        return [
            'entity_type' => 'required|string|tableName',
            'name_en' => 'required|string|max:255',
            'name_fa' => 'required|string|max:512',
            'description' => 'nullable|string',
            'icon' => 'nullable|string',
            'color' => 'nullable|string',
            'keys' => 'nullable|array',
            'values' => 'nullable|array',
        ];
    }
}
