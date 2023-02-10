<?php

namespace App\Core\EntityCustomTypes\Validator;

use App\Core\General\Contracts\EntityValidator;

class EntityCustomTypeValidator extends EntityValidator
{

    public function rules(): array
    {
        return [
            'entity' => 'required|string|in:'.implode(',', array_keys(config('entityCustomType.model_map'))),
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
