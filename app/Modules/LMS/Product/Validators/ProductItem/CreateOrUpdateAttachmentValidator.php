<?php

namespace App\Modules\LMS\Product\Validators\ProductItem;

use App\Core\General\Contracts\EntityValidator;

class CreateOrUpdateAttachmentValidator extends EntityValidator
{
    public function rules(): array
    {
        return [
            'attachment_id' => 'nullable|exists:attachments,id',
            'title' => 'required|string',
            'stream_service' => 'required|string',
            'stream_id' => 'required|numeric',
            'url' => 'required|string',
            'size' => 'required|string',
            'duration' => 'required|numeric',
            'type' => 'required|string',
        ];
    }
}
