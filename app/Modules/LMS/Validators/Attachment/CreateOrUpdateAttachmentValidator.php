<?php

namespace App\Modules\LMS\Validators\Attachment;

use App\Core\General\Contracts\EntityValidator;

class CreateOrUpdateAttachmentValidator extends EntityValidator
{
    public function rules(): array
    {
        return [
            'title' => 'required|string',
            'stream_service' => 'required|string',
            'stream_id' => 'required|numeric',
            'url' => 'required|url',
            'size' => 'required|numeric',
            'duration' => 'required|numeric',
            'type' => 'required|numeric',
        ];
    }
}
