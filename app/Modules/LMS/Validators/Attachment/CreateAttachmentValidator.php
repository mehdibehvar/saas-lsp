<?php

namespace Modules\LMS\Validators\Attachment;

use Core\Contracts\EntityValidator;

class CreateAttachmentValidator extends EntityValidator
{
    public function rules(): array
    {
        return [
            'itemId' => 'required|exists:product_items,id',
            'title' => 'required|string',
            'item_spot_id' => 'required|numeric',
            'item_kavimo_id' => 'required|numeric',
            'url' => 'required|url',
            'size' => 'required|numeric',
            'duration' => 'required|numeric',
            'type' => 'required|numeric',
        ];
    }
}
