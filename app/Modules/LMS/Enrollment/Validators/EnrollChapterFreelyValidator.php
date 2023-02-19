<?php

namespace App\Modules\LMS\Enrollment\Validators;

use App\Core\General\Contracts\EntityValidator;

class EnrollChapterFreelyValidator extends EntityValidator
{
    public function rules(): array
    {
        return [
            'user_id' => 'required|exists:users,id',
            'chapter_ids' => 'required',
            'check' => 'required|in:on',
        ];
    }
}
