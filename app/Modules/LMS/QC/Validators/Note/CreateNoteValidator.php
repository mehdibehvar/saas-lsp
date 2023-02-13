<?php

namespace App\Modules\LMS\QC\Validators\Note;

use App\Core\General\Contracts\EntityValidator;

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
