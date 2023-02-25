<?php

namespace App\Modules\LMS\Faculty\Validators\Mentor;

use App\Core\General\Contracts\EntityValidator;
use App\Modules\LMS\Faculty\Enums\Level;

class AssignMentorToAProductValidator extends EntityValidator
{
    public function rules(): array
    {
        return [
            'user_id' => 'required|exists:users,id',
            'product_id' => 'required|exists:lms_products,id',
            'level' => 'required',
            'is_assistant' => 'required|in:1,0',
        ];
    }

    public function hasCustomError(): bool
    {
        if (!Level::tryFrom($this->requestData['level'][0])) {
            $this->setError('سطح انتخاب شده نامعتبر است');
            return true;
        }

        return false;
    }
}
