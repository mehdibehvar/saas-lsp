<?php

namespace App\Core\CustomStatus\Validators;

use App\Core\CustomStatus\Enums\CustomStatusEntity;
use App\Core\CustomStatus\Enums\CustomStatusPosition;
use App\Core\General\Contracts\EntityValidator;
use Illuminate\Validation\Rule;

class CreateOrUpdateCustomStatusValidator extends EntityValidator
{
    public function rules(): array
    {
        $validEntities = collect(CustomStatusEntity::cases())->pluck('value')->toArray();
        $validPositions = collect(CustomStatusPosition::cases())->pluck('value')->toArray();
        return [
            'name_fa' => 'required|string|max:80',
            'name_en' => 'required|string|max:80',
            'sort_order' => 'required|integer',
            'color' => 'nullable|string',
            'default_comment' => 'nullable|string',
            'entity_type' => ['required', Rule::in($validEntities)],
            'position' => ['required', Rule::in($validPositions)],
        ];
    }
}
