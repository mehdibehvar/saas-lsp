<?php

namespace App\Modules\HLMS\Validators;

use App\Core\General\Contracts\EntityValidator;

class SubscriptionValidator extends EntityValidator
{
    public function rules(): array
    {
        return [
            'user_id' => 'required|exists:users,id',
            'course_id' => 'required|exists:hlms_courses,id',
            'pay_amount' => 'required|numeric',
            'payload' => 'nullable',
            'is_active' => 'nullable|in:on',
        ];
    }
}
