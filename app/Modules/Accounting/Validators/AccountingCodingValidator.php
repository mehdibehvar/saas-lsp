<?php

namespace App\Modules\Accounting\Validators;

use App\Core\General\Contracts\EntityValidator;
use App\Modules\Accounting\Enums\CodingGroups;

class AccountingCodingValidator extends EntityValidator
{
    public function rules(): array
    {
        return [
            'account_name' => 'required|string|max:512',
            'account_id' => 'required|numeric',
            'account_group' => 'required|in:'.implode(',', array_column(CodingGroups::cases(), 'value')),
        ];
    }
}

