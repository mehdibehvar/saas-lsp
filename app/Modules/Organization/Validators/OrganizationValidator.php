<?php

namespace App\Modules\Organization\Validators;

use App\Core\General\Contracts\EntityValidator;
use App\Modules\Organization\Enums\OrganizationSize;
use App\Modules\Organization\Enums\OrganizationType;

class OrganizationValidator extends EntityValidator
{
    public function rules(): array
    {
        return [
            'parent_id' => 'nullable|exists:organizations,id',
            'max_discount_percent' => 'required|nullable',
            'slug' => 'required|max:64',
            'name_en' => 'required|max:128',
            'name_fa' => 'required|max:256',
            'size' => 'required|in:'.implode(',', array_column(OrganizationSize::cases(), 'value')),
            'type' => 'nullable|in:'.implode(',', array_column(OrganizationType::cases(), 'value')),
            'description' => 'required|string',
            'supervisors_id' => 'required|array',
            'supervisors_id.*' => 'exists:users,id',
        ];
    }
}
