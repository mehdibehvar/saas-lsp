<?php

namespace App\Modules\LMS\Faculty\Validators\Mentor;

use App\Core\General\Contracts\EntityValidator;

class UpdateUserSlugValidator extends EntityValidator
{
    public function rules(): array
    {
        return [
            'slug' => 'required|unique:users,slug',
        ];
    }
}
