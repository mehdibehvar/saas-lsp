<?php

namespace App\Validators;

use App\Core\General\Contracts\EntityValidator;

class BaseSortOrderValidator extends EntityValidator
{
    public function rules(): array
    {
        return [
            'id' => ['required', 'integer'],
            'newIndex' => ['required', 'integer', 'min:1'],
            'oldIndex' => ['required', 'integer', 'min:1'],
        ];
    }
}
