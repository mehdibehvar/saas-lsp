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

namespace App\Modules\OKB\Validators;

use App\Core\General\Contracts\EntityValidator;
use App\Core\Platform\EntitiesMap\Entities\EntitiesMap;
use App\Core\SuperType\Entities\SuperType;
use App\Core\Term\Entities\Term;

class OKBTopicValidator extends EntityValidator
{
    public function rules(): array
    {
        $entityType     = $this->get('entity_type');
        $required       = request()->route('topic') ? 'nullable' : 'required';
        $termTable      = (new Term())->getTable();
        $superTypeTable = (new SuperType())->getTable();

        return [
            'entity_type' => 'nullable|string|in:' . implode(',', EntitiesMap::allTableName()),
            'entity_id'   => "nullable|numeric|exists:{$entityType},id",
            'super_type'  => "{$required}|exists:{$superTypeTable},id",
            'category'    => "{$required}|exists:{$termTable},id",
            'title'       => 'required|min:10|max:255',
            'content'     => 'required|min:30',
            'is_public'   => 'nullable|in:on',
            //            'attachment' => 'nullable',
            'unique_id' => 'string|size:32',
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
            'subject'    => 'موضوع',
        ];
    }
}
