<?php

namespace App\Modules\LMS\Product\Validators\Product;

use App\Core\General\Contracts\EntityValidator;

class UploadCatalogueAndBannerValidator extends EntityValidator
{
    public function rules(): array
    {
        return [
            'file' => 'required',
            'title' => 'required|string|min:3',
            'description' => 'nullable|min:3',
        ];
    }
}
