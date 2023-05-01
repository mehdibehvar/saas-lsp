<?php

namespace App\Core\SuperType\Validator;

use App\Core\General\Contracts\EntityValidator;

class SuperTypeValidator extends EntityValidator
{

    public function rules(): array
    {
        return [
            'entity' => 'required|string|in:' . implode(',', array_keys(config('superType.model_map'))),
            'name_en' => 'required|string|max:255',
            'name_fa' => 'required|string|max:512',
            'description' => 'nullable|string',
            'icon' => 'required|string',
            'color' => 'required|string',
            'keys' => 'nullable|array',
            'values' => 'nullable|array',
        ];
    }
}
