<?php

namespace App\Modules\LMS\Product\Validators\ProductItem;

use App\Core\General\Contracts\EntityValidator;

class CreateOrUpdateAttachmentValidator extends EntityValidator
{
    public function rules(): array
    {
        return [
            'attachment_id' => 'nullable|exists:attachments,id',
            'file' => 'required|file',
            'title' => 'required|string',
            'stream_service' => 'nullable|string',
            'stream_id' => 'nullable|numeric',
            'url' => 'nullable|string',
            'size' => 'nullable|string',
            'duration' => 'nullable|numeric',
            'type' => 'nullable|string',
        ];
    }
}
