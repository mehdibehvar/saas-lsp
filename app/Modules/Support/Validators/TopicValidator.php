<?php

namespace Modules\Support\Validators;

use Core\Contracts\EntityValidator;
use Modules\Support\Enums\Subject;

class TopicValidator extends EntityValidator
{
    public function rules(): array
    {
        return [
            'title' => 'required|min:10',
            'content' => 'required|min:30',
            'attachment' => 'nullable|file',
            'subject' => 'nullable|in:'.Subject::TIP.','.Subject::QUESTION,
        ];
    }

    public function messages(): array
    {
        return [
            'title.min' => 'عنوان سوال باید حداقل 10 کاراکتر باشد.',
            'content.min' => 'توضیحات سوال باید حداقل 30 کاراکتر باشد.',
        ];
    }

    public function attributes(): array
    {
        return [
            'title' => 'عنوان',
            'content' => 'محتوا',
            'attachment' => 'فایل ضمیمه',
            'subject' => 'موضوع',
        ];
    }
}
