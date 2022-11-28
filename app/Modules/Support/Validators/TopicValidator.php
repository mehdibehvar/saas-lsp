<?php

namespace Modules\Support\Validators;

use Core\Contracts\EntityValidator;
use Modules\Support\Enums\Subject;

class TopicValidator extends EntityValidator
{
    public function rules(): array
    {
        return [
            'entity_id' => 'required|numeric',
            'entity_type' => 'required|string',
            'title' => 'required|min:10',
            'content' => 'required|min:30',
            'attachment' => 'nullable|file',
            'is_anonymous' => 'nullable|in:0,1',
            'subject' => 'nullable|in:'.Subject::TIP.','.Subject::QUESTION,
        ];
    }

    public function hasCustomError(): bool
    {
        $model = base64_decode($this->get('entity_type'));
        if (! class_exists($model) || ! method_exists($model, 'query')) {
            $this->setError('اطلاعات ارسال صحیح نمی باشد، لطفا مجددا تلاش کنید.');

            return true;
        }
        $entity = $model::query()->find($this->get('entity_id'));
        if (! $entity) {
            $this->setError('اطلاعات ارسال صحیح نمی باشد، لطفا مجددا تلاش کنید.');

            return true;
        }

        return true;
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
