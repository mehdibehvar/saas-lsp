<?php

namespace App\Modules\LMS\Validators\Product;

use App\Core\General\Contracts\EntityValidator;

class AddItemValidator extends EntityValidator
{
    public function rules(): array
    {
        return [
            'chapter_id' => 'required|numeric',
            'type' => 'required',
            'title' => 'required|string',
        ];
    }
}
