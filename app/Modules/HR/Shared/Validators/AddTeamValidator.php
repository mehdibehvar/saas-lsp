<?php

namespace App\Modules\HR\Shared\Validators;

use App\Core\General\Contracts\EntityValidator;

class AddTeamValidator extends EntityValidator
{
    public function rules(): array
    {
        return [
            'name_fa' => 'required|string',
            'name_en' => 'required|string',
            'manager_id' => 'nullable',
            'icon' => 'required|string',
            'color' => 'required|string',
        ];
    }
}
