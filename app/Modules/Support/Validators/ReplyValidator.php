<?php

namespace Modules\Support\Validators;

use Core\Contracts\EntityValidator;

class ReplyValidator extends EntityValidator
{
    public function rules(): array
    {
        return [
            'content' => 'required|min:10',
            'attachment' => 'nullable|file|max:512',
        ];
    }

    public function messages(): array
    {
        return [
            'content.min' => 'پاسخ ارسالی باید حداقل ۱۰ حرف باشد',
        ];
    }
}
