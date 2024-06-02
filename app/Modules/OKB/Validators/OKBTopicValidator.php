<?php

namespace App\Modules\OKB\Validators;

use App\Core\General\Contracts\EntityValidator;
use App\Core\Platform\EntitiesMap\Entities\EntitiesMap;

class OKBTopicValidator extends EntityValidator
{
    public function rules(): array
    {
        $entity_type = $this->get('entity_type');
        $required = request()->route('topic') ? 'nullable' : 'required';

        return [
            'entity_type' => 'nullable|string|in:'.implode(',', EntitiesMap::allTableName()),
            'entity_id' => "nullable|numeric|exists:$entity_type,id",
            'super_type' => "$required|exists:super_types,id",
            'title' => 'required|min:10|max:255',
            'content' => 'required|min:30',
            'is_public' => 'nullable|in:0,1',
//            'attachment' => 'nullable',
            'unique_id' => 'string|size:32'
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
