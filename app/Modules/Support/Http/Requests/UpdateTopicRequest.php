<?php

declare(strict_types = 1);

/*
 * This file is part of the LSP API and Panels projects
 *
 * Copyright (c) >= 2023 LSP
 *
 * file that was distributed with this source code.
 *
 * Feel free to edit as you please, and have fun.
 * Please follow OOP, SOLID and linux philosophy in development and becarefull about anti-patterns
 *
 * @CTO Mehrdad Dadkhah <dadkhah.ir@gmail.com>
 */

namespace App\Modules\Support\Http\Requests;

use App\Http\Requests\BaseRequest;
use App\Modules\Support\Enums\TopicSection;

class UpdateTopicRequest extends BaseRequest
{
    public function rules(): array
    {
        $modelMap   = config('support.model_map');
        $models     = implode(',', array_keys($modelMap));
        $entityType = $this->get('entity_type');

        return [
            'entity_type'  => "nullable|string|in:{$models}",
            'entity_id'    => "nullable|exists:{$entityType},id",
            'title'        => 'required|min:10|max:255',
            'content'      => 'required|min:30',
            'attachment'   => 'nullable',
            'is_anonymous' => 'nullable|in:0,1',
            // 'category' => 'nullable|numeric|exists:terms,id',
            'section'    => 'nullable|in:' . implode(',', array_column(TopicSection::cases(), 'value')),
            'community'  => 'nullable|numeric|exists:support_communities,id',
            'department' => 'nullable|exists:org_organizations,id',
            'unique_id'  => 'string|size:32',
        ];
    }

    public function messages(): array
    {
        return [
            'title.min'   => 'عنوان تاپیک باید حداقل 10 کاراکتر باشد.',
            'content.min' => 'توضیحات تاپیک باید حداقل 30 کاراکتر باشد.',
        ];
    }

    public function attributes(): array
    {
        return [
            'title'      => 'عنوان',
            'content'    => 'محتوا',
            'attachment' => 'فایل ضمیمه',
            'subject'    => 'جامعه',
        ];
    }
}
