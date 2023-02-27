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
            'size' => 'required|in:'.OrganizationSize::PERSONAL->value.','.OrganizationSize::SMALL->value.','.OrganizationSize::MEDIUM->value.','.OrganizationSize::LARGE->value.','.OrganizationSize::ENTERPRISE->value,
            'type' => 'nullable|in:'.OrganizationType::ORGANIZATION->value.','.OrganizationType::DEPARTMENT->value,
            'description' => 'required|string',
            'supervisors_id' => 'required|array',
            'supervisors_id.*' => 'exists:users,id',
        ];
    }
}
