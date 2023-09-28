<?php

namespace App\Core\User\Validators\API;

use App\Core\General\Contracts\EntityValidator;

class UploadProfileImageValidator extends EntityValidator
{
    public function rules(): array
    {
        return [
            'file' => 'required',
            'title' => 'nullable|string',
            'attachment_id' => 'nullable|exists:core_attachments,id',
        ];
    }
}
