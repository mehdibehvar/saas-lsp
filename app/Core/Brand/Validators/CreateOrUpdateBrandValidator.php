<?php

namespace App\Core\Brand\Validators;

use App\Core\General\Contracts\EntityValidator;

class CreateOrUpdateBrandValidator extends EntityValidator
{
    public function rules(): array
    {
        return [
            'slug'=> 'required|string',
            'name_fa'=> 'required|string|max:80',
            'name_en'=> 'required|string|max:80',
            //'logo'=> 'nullable|string|max:1024',
            'description'=> 'nullable|string|max:1024',
        ];
    }
}
