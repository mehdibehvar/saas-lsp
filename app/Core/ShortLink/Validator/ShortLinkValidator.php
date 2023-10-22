<?php

namespace App\Core\ShortLink\Validator;

use App\Core\General\Contracts\EntityValidator;

class ShortLinkValidator extends EntityValidator
{
    public function rules(): array
    {
        return [
            'url' => 'required|url|max:2048',
            'alias' => 'nullable|max:32',
            'domain' => 'nullable|numeric'
        ];
    }
}
