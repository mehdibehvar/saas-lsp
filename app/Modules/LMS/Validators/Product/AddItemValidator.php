<?php

namespace Modules\LMS\Validators\Product;

use Core\Contracts\EntityValidator;

class AddItemValidator extends EntityValidator
{
    public function rules(): array
    {
        return [
            'course_id' => 'required|numeric|exists:products,id',
            'chapter_id' => 'required|numeric',
            'type' => 'required',
            'title' => 'required|string',
        ];
    }
}
