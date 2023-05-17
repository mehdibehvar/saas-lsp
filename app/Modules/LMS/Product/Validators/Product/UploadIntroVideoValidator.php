<?php

namespace App\Modules\LMS\Product\Validators\Product;

use App\Core\General\Contracts\EntityValidator;

class UploadIntroVideoValidator extends EntityValidator
{
    public function rules(): array
    {
        return [
            'file' => 'required|mimes:mp4',
            'title' => 'required|string|min:3',
            'description' => 'nullable|min:3',
        ];
    }
}
