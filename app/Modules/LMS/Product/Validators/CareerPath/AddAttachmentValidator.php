<?php

namespace App\Modules\LMS\Product\Validators\CareerPath;

use App\Core\General\Contracts\EntityValidator;

class AddAttachmentValidator extends EntityValidator
{
    public function rules(): array
    {
        return [
            'file' => 'required|file',
            'type' => 'required|in:voice,text',
        ];
    }
}
