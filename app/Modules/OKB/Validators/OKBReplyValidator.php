<?php

namespace App\Modules\OKB\Validators;

use App\Core\General\Contracts\EntityValidator;

class OKBReplyValidator extends EntityValidator
{
    public function rules(): array
    {
        return [
            'content' => 'required|min:10',
//            'attachment' => 'nullable',
            'unique_id' => 'string|size:32'
        ];
    }

    public function messages(): array
    {
        return [
            'content.min' => 'پاسخ ارسالی باید حداقل ۱۰ حرف باشد',
        ];
    }
}
