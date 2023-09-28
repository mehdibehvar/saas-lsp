<?php

namespace App\Core\User\Validators\API;

use App\Core\General\Contracts\EntityValidator;

class UpdateMobileNumberValidator extends EntityValidator
{
    public function rules(): array
    {
        return [
            'input' => 'required|mobile|unique:users,mobile'
        ];
    }

    public function attributes(): array
    {
        return ['input' => 'شماره موبایل'];
    }
}
