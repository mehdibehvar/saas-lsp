<?php

namespace App\Modules\LMS\Product\Validators\Product;

use App\Core\General\Contracts\EntityValidator;

class SetColorValidator extends EntityValidator
{
    public function rules(): array
    {
        return [
            'color' => 'nullable',
        ];
    }

    public function hasCustomError(): bool
    {
        return false;
    }
}
