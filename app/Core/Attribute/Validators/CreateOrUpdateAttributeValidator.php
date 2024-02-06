<?php

namespace App\Core\Attribute\Validators;

use App\Core\Attribute\Enums\AttributeEntity;
use App\Core\Attribute\Enums\AttributeTemplate;
use App\Core\Attribute\Enums\AttributeType;
use App\Core\General\Contracts\EntityValidator;
use Illuminate\Validation\Rule;

class CreateOrUpdateAttributeValidator extends EntityValidator
{
    public function rules(): array
    {
        $validFilterType = collect(AttributeType::cases())->pluck('value')->toArray();
        $validFilterEntity = collect(AttributeEntity::cases())->pluck('value')->toArray();
        $validFilterTemplate = collect(AttributeTemplate::cases())->pluck('value')->toArray();
        return [
            'name_fa' => 'required|string|max:100',
            'name_en' => 'required|string|max:100',
            'is_filterable' => 'nullable|boolean',
            'is_active' => 'nullable|boolean',
            'is_important' => 'nullable|boolean',
            'is_effective_in_price' => 'nullable|boolean',
            'sort_order' => 'required|integer',
            'icon' => 'nullable|string',
            'categories' => 'required|array',
            'categories.*' => 'exists:core_terms,id',
            'type' => ['required', Rule::in($validFilterType)],
            'entity' => ['required', Rule::in($validFilterEntity)],
            'template' => ['required', Rule::in($validFilterTemplate)],
        ];
    }
}
