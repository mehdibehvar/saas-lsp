<?php

namespace App\Modules\Accounting\Validators;

use App\Core\General\Contracts\EntityValidator;
use App\Modules\Accounting\Enums\AccountGroups;

class AccountingCodingValidator extends EntityValidator
{
    public function rules(): array
    {
        return [
            'account_name' => 'required|string|max:512',
            'account_id' => 'required|numeric',
            'account_group' => 'required|in:'.AccountGroups::INCOME->value.','.AccountGroups::ASSET->value.','.
                AccountGroups::DEBT->value.','.AccountGroups::EQUITY->value.','.AccountGroups::EXPENSE->value,
        ];
    }
}

