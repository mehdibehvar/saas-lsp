<?php

namespace App\Core\User\Validators\API;

use App\Core\General\Contracts\EntityValidator;

class UpdateUserValidator extends EntityValidator
{
    public function rules(): array
    {
        return [
            'real_name' => 'required|string',
            'display_name' => 'nullable|string',
            'gender' => 'nullable|in:m,f,n',
            'birth_date' => 'nullable|date',
        ];
    }
}
