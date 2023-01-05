<?php

namespace Modules\LMS\Validators\Note;

use Core\Contracts\EntityValidator;

class CreateNoteValidator extends EntityValidator
{
    public function rules(): array
    {
        return [
            'slug' => 'required|string',
            'product_item_id' => 'required|numeric|exists:product_items,id',
            'note' => 'required|string',
        ];
    }
}
