<?php

namespace App\Modules\LMS\Product\Validators\Product;

use App\Core\General\Contracts\EntityValidator;

class UploadCatalogueAndBannerValidator extends EntityValidator
{
    public function rules(): array
    {
        return [
            'banner' => 'nullable',
            'catalogue' => 'nullable',
        ];
    }
}
