<?php

namespace App\Core\Filter\Validators;

use App\Core\Bank\Enums\BankAccountIban;
use App\Core\Bank\Enums\BankAccountStatus;
use App\Core\Filter\Enums\FilterEntity;
use App\Core\Filter\Enums\FilterType;
use App\Core\General\Contracts\EntityValidator;
use Illuminate\Validation\Rule;

class CreateOrUpdateFilterValueValidator extends EntityValidator
{
    public function rules(): array
    {
        return [
            'filter_id' => 'required|exists:core_filters,id',
            'value_fa' => 'required|string|max:100',
            'value_en' => 'nullable|string|max:100',
        ];
    }
}
