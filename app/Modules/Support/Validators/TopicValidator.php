<?php

namespace Modules\Support\Validators;

use Core\Contracts\EntityValidator;
use Modules\Support\Enums\Subject;
use Modules\Support\Enums\TopicStatus;

class TopicValidator extends EntityValidator
{
    public function rules(): array
    {
        // TODO: fix TopicValidator.
        return [
            //'entity_id' => 'required|numeric',
            //'entity_type' => 'required|string',
            'title' => 'required|min:10|max:255',
            'content' => 'required|min:30',
            'attachment' => 'nullable|file',
            'is_anonymous' => 'nullable|in:0,1',
            //'category' => 'nullable|numeric|exists:terms,id',
            'subject' => 'nullable|in:'.Subject::TIP->value.','.Subject::QUESTION->value,
        ];
    }

/*    public function hasCustomError(): bool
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
    }*/

    public function messages(): array
    {
        return [
            'title.min' => 'عنوان تاپیک باید حداقل 10 کاراکتر باشد.',
            'content.min' => 'توضیحات تاپیک باید حداقل 30 کاراکتر باشد.',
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
