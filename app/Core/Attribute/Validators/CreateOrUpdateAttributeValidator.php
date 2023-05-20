<?php

namespace App\Core\Attribute\Validators;

use App\Core\Bank\Enums\BankAccountIban;
use App\Core\Bank\Enums\BankAccountStatus;
use App\Core\Filter\Enums\FilterEntity;
use App\Core\Filter\Enums\AttributeType;
use App\Core\General\Contracts\EntityValidator;
use Illuminate\Validation\Rule;

class CreateOrUpdateAttributeValidator extends EntityValidator
{
    public function rules(): array
    {
        $validFilterType = collect(AttributeType::cases())->pluck('value')->toArray();
        $validFilterEntity = collect(FilterEntity::cases())->pluck('value')->toArray();
        return [
            'name_fa' => 'required|string|max:100',
            'name_en' => 'required|string|max:100',
            'is_filterable' => 'required|boolean',
            'is_active' => 'required|boolean',
            'is_important' => 'required|boolean',
            'sort_order' => 'required|integer',
            'icon' => 'nullable|string',
            'categories' => 'required|array',
            'categories.*' => 'exists:core_terms,id',
            'type' => ['required', Rule::in($validFilterType)],
            'entity' => ['required', Rule::in($validFilterEntity)],
        ];
    }
}
