<?php

namespace App\Modules\Support\Validators;

use App\Core\General\Contracts\EntityValidator;
use App\Modules\Support\Enums\TopicSection;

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
            'section' => 'nullable|in:'.TopicSection::COMMUNITY->value.','.TopicSection::TICKETING->value.','.TopicSection::EXPERIENCE->value,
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
