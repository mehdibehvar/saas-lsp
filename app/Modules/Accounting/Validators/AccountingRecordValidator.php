<?php

namespace App\Modules\Accounting\Validators;

use App\Core\General\Contracts\EntityValidator;
use App\Core\General\Enums\EntityType;
use App\Modules\Accounting\Enums\RecordStatus;
use App\Modules\Accounting\Enums\RecordType;

class AccountingRecordValidator extends EntityValidator
{
    public function rules(): array
    {
        return [
            'coding_id' => 'required|numeric|exists:accounting_coding,id',
            'payment_id' => 'nullable|numeric|exists:payments,id',
            'parent_id' => 'nullable|numeric|exists:accounting_records,id',
            'from_id' => 'nullable|exists:users,id',
            'to_id' => 'nullable|exists:users,id',
            'entity_type' => 'nullable|string|in:'.implode(',', array_column(EntityType::cases(), 'value')),
            'entity_id' => 'nullable|numeric',
            'type' => 'nullable|in:'.implode(',', array_column(RecordType::cases(), 'value')),
            'status' => 'required|in:'.implode(',', array_column(RecordStatus::cases(), 'value')),
            'description' => 'nullable|string',
            'amount' => 'required|numeric',
        ];
    }
}
