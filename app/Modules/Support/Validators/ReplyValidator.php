<?php

namespace Modules\Support\Validators;

use App\Core\User\Facades\UserService;
use Core\Contracts\EntityValidator;
use Modules\Support\Entities\Reply;

class ReplyValidator extends EntityValidator
{
    public function rules(): array
    {
        return [
            'content' => 'required|min:10',
            'attachment' => 'nullable',
        ];
    }

    public function messages(): array
    {
        return [
            'content.min' => 'پاسخ ارسالی باید حداقل ۱۰ حرف باشد',
        ];
    }
}
