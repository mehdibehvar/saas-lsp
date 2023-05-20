<?php

namespace App\Core\Attribute\Validators;

use App\Core\Bank\Enums\BankAccountIban;
use App\Core\Bank\Enums\BankAccountStatus;
use App\Core\Filter\Enums\FilterEntity;
use App\Core\Filter\Enums\AttributeType;
use App\Core\General\Contracts\EntityValidator;
use Illuminate\Validation\Rule;

class CreateOrUpdateAttributeValueValidator extends EntityValidator
{
    public function rules(): array
    {
        return [
            'attribute_id' => 'required|exists:core_attributes,id',
            'value_fa' => 'required|string|max:100',
            'value_en' => 'nullable|string|max:100',
        ];
    }
}
