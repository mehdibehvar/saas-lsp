<?php

namespace Core\Access\Validators;

use Core\Contracts\EntityValidator;

class UpdateRolePermissionValidator extends EntityValidator
{
    public function rules(): array
    {
        return [
            'permissions[]' => 'required',
        ];
    }
}
