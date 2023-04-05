<?php

namespace App\Modules\LMS\Product\Validators\Product;

use App\Core\General\Contracts\EntityValidator;

class ImportChapterValidator extends EntityValidator
{
    public function rules(): array
    {
        return [
            'chapter_ids' => 'required|array',
        ];
    }
}
