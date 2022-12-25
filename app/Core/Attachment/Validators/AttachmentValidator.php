<?php

namespace App\Core\Attachment\Validators;

use Core\Contracts\EntityValidator;

class AttachmentValidator extends EntityValidator
{
    public function rules(): array
    {
        return [
            'title' => 'required|max:250',
            'file' => request()->routeIs('core.file.manager.store') ? 'required' : 'nullable',
        ];
    }
}
