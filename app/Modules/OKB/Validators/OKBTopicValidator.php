<?php

namespace Modules\OKB\Validators;

use Core\Contracts\EntityValidator;
use Modules\OKB\Enums\Subject;
use Modules\OKB\Enums\TopicStatus;

class OKBTopicValidator extends EntityValidator
{
    public function rules(): array
    {
        $model_map = config('support.model_map');
        $models = implode(',', array_keys($model_map));
        $entity_type = $this->get('entity_type');
        $required = request()->route('topic') ? 'nullable' : 'required';

        return [
            'entity_type' => "$required|string|in:$models",
            'entity_id' => "$required|exists:$entity_type,id",
            'custom_type' => "$required|exists:entity_custom_types,id",
            'title' => 'required|min:10|max:255',
            'content' => 'required|min:30',
            'is_public' => 'nullable|in:0,1',
            'attachment' => 'nullable',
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
