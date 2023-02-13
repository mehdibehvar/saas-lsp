<?php

namespace App\Modules\LMS\Enrollment\Validators;

use App\Core\General\Contracts\EntityValidator;

class AddCertificationValidator extends EntityValidator
{
    public function rules(): array
    {
        return [
            'user_id' => 'required|exists:users,id',
            'fullname' => 'required|string|min:5',
            'product_id' => 'required|exists:products,id',
            'grade' => 'required|date',
            'exported_at' => 'nullable',
            'check' => 'required|in:on',
        ];
    }
}
