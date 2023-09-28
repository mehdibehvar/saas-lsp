<?php

namespace App\Modules\Accounting\Validators;

use App\Core\General\Contracts\EntityValidator;
use App\Modules\Accounting\Enums\AccountRelatedEntity;
use App\Modules\Accounting\Enums\AccountType;
use App\Modules\Accounting\Enums\AccountSide;
use Illuminate\Validation\Rule;

class AccountValidator extends EntityValidator
{
    public function rules(): array
    {
        $account = request()->route('accountingAccount');

        return [
            'code' => [
                'required', 'string', 'max:32',
                Rule::unique('accounting_accounts', 'code')->ignore($account->id ?? null),
            ],
            'parent_id' => 'nullable|exists:accounting_accounts,id',
            'title' => 'required|string|max:256',
            'editable' => 'nullable|in:on',
            'description' => 'nullable|string',
            'type' => 'required|in:'.implode(',', array_column(AccountType::cases(), 'value')),
            'side' => 'nullable|in:'.implode(',', array_column(AccountSide::cases(), 'value')),
            'account_related_entity' => 'nullable|in:'.implode(',', array_column(AccountRelatedEntity::cases(), 'value')),
        ];
    }

    public function attributes(): array
    {
        return ['code' => 'کد'];
    }
}
