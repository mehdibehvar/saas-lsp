<?php

namespace App\Core\Platform\Validators;

use App\Core\General\Contracts\EntityValidator;

class ThemeValidator extends EntityValidator
{
    public function rules(): array
    {
        return [
            'name_fa' => 'required|string|max:512',
            'name_en' => 'required|string|max:256',
        ];
    }
}
