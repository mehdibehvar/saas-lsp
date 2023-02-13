<?php

namespace App\Modules\LMS\Enrollment\Validators;

use App\Core\General\Contracts\EntityValidator;

class EnrollGiftsValidator extends EntityValidator
{
    public function rules(): array
    {
        return [
            'src_product_id' => 'required|exists:products,id',
            'target_product_id' => 'required|exists:products,id',
            'check' => 'required|in:on',
        ];
    }
}
