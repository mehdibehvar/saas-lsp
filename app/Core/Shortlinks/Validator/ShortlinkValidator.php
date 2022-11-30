<?php

namespace Core\Shortlinks\Validator;

use Core\Contracts\EntityValidator;

class ShortlinkValidator extends EntityValidator
{
    public function rules(): array
    {
        return [
            'url' => 'required|url|max:512',
            'alias' => 'nullable|max:32',
            'domain' => 'nullable|numeric',
            'password' => 'nullable|string',
            'description' => 'nullable|string',
        ];
    }
}
