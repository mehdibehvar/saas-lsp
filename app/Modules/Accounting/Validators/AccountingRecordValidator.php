<?php

namespace App\Modules\Accounting\Validators;

use App\Core\General\Contracts\EntityValidator;
use App\Modules\Accounting\Enums\AccountRecordStatus;
use App\Modules\Accounting\Enums\AccountRecordType;

class AccountingRecordValidator extends EntityValidator
{
    public function rules(): array
    {
        return [
            'coding_id' => 'required|numeric|exists:id,accounting_coding',
            'payment_id' => 'required|numeric|exists:id,payments',
            'parent_id' => 'nullable|numeric|exists:id,accounting_records',
            'from_id' => 'nullable|numeric|exists:id,users',
            'to_id' => 'nullable|numeric|exists:id,users',
            'entity_type' => 'required|string',
            'entity_id' => 'required|numeric',
            'type' => 'nullable|in:'.AccountRecordType::EXPENSE->value.'.'.AccountRecordType::INCOME->value,
            'status' => 'nullable|in:'.AccountRecordStatus::PERMANENT->value.'.'.AccountRecordStatus::TEMPORARY->value,
            'description' => 'nullable|string',
        ];
    }
}
