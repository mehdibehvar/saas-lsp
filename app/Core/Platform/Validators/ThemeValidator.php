<?php

namespace App\Core\Platform\Validators;

use App\Core\General\Contracts\EntityValidator;
use App\Core\Platform\Enums\ThemeMode;

class ThemeValidator extends EntityValidator
{
    public function rules(): array
    {
        return [
            'name_fa' => 'required|string|max:512',
            'name_en' => 'required|string|max:256',
            'mode' => 'required|in:'.implode(',', array_column(ThemeMode::cases(), 'value')),
        ];
    }
}
