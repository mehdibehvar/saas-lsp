<?php

namespace App\Modules\Support\Validators;

use App\Core\General\Contracts\EntityValidator;

class ReplyValidator extends EntityValidator
{
    public function rules(): array
    {
        return [
            'content' => 'required|min:10',
            'attachment' => 'nullable',
            'unique_id' => 'string|size:32',
        ];
    }

    public function messages(): array
    {
        return [
            'content.min' => 'پاسخ ارسالی باید حداقل ۱۰ حرف باشد',
        ];
    }
}
