<?php

namespace App\Core\Access\Validators;

use App\Core\General\Contracts\EntityValidator;

class UpdateRolePermissionValidator extends EntityValidator
{
    public function rules(): array
    {
        return [
            'permissions' => 'required',
        ];
    }
}
