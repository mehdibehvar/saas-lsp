<?php

namespace Modules\Support\Validators;

use Core\Contracts\EntityValidator;
use Modules\Support\Enums\Subject;

class TopicValidator extends EntityValidator
{
    public function rules(): array
    {
        $model_map = config('support.model_map');
        $models = implode(',', array_keys($model_map));
        $entity_type = $this->get('entity_type');
        $required = request()->route('topic') ? 'nullable' : 'required';

        // TODO: fix TopicValidator.
        return [
            'entity_type' => "$required|string|in:$models",
            'entity_id' => "$required|exists:$entity_type,id",
            'title' => 'required|min:10|max:255',
            'content' => 'required|min:30',
            'attachment' => 'nullable',
            'is_anonymous' => 'nullable|in:0,1',
            //'category' => 'nullable|numeric|exists:terms,id',
            'subject' => 'nullable|in:'.Subject::TIP->value.','.Subject::QUESTION->value,
        ];
    }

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
