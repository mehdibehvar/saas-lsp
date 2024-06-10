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

        return [
            'entity_type' => "nullable|string|in:$models",
            'entity_id' => "nullable|exists:$entity_type,id",
            'title' => 'required|min:10|max:255',
            'content' => 'required|min:30',
            'attachment' => 'nullable',
            'is_anonymous' => 'nullable|in:0,1',
            //'category' => 'nullable|numeric|exists:terms,id',
            'section' => 'nullable|in:'.implode(',', array_column(TopicSection::cases(), 'value')),
            'community' => 'nullable|numeric|exists:support_communities,id',
            'department' => 'nullable|exists:org_organizations,id',
            'unique_id' => 'string|size:32',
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
            'subject' => 'جامعه',
        ];
    }
}
