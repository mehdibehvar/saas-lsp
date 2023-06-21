<?php

namespace App\Modules\LMS\Faculty\Validators;

use App\Core\General\Contracts\EntityValidator;

class UpdateTeacherValidator extends EntityValidator
{
    public function rules(): array
    {
        return [
            'real_name' => 'required|string',
            'slug' => 'required|string|unique:users,slug',
        ];
    }
}
