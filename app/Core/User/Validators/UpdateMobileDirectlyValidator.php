<?php

namespace App\Core\User\Validators;

use App\Core\General\Contracts\EntityValidator;

class UpdateMobileDirectlyValidator extends EntityValidator
{
    public function rules(): array
    {
        return [
            'user_id' => 'required|exists:users,id',
            'mobile' => 'required|mobile|unique:users,mobile'
        ];
    }
}
