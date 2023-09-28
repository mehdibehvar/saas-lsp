<?php

namespace App\Core\User\Validators;

use App\Core\General\Contracts\EntityValidator;

class UpdateUserInfoValidator extends EntityValidator
{
    public function rules(): array
    {
        return [
            'display_name' => 'required|string|min:2',
            'real_name' => 'required|string|min:2'
        ];
    }
}
