<?php

namespace App\Core\Attachment\Validators;

use App\Core\General\Contracts\EntityValidator;

class AttachmentValidator extends EntityValidator
{
    public function rules(): array
    {
        return [
            'title' => 'required|max:250',
            'file' => request()->routeIs('core.file.manager.store') ? 'required' : 'nullable',
        ];
    }

    public function hasCustomError(): bool
    {
        // TODO: validate file data.
//        $fileData = json_decode($this->get('file'), true);
        return false;
    }
}
