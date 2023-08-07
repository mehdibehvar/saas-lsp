<?php

namespace App\Modules\Accounting\Validators;

use App\Core\General\Contracts\EntityValidator;
use App\Core\Platform\EntitiesMap\Entities\EntitiesMap;
use App\Modules\Accounting\Enums\DocumentType;

class DocumentValidator extends EntityValidator
{
    public function rules(): array
    {
        return [
            'doc_id' => 'required|numeric',
            'type' => 'nullable|in:'.implode(',', array_column(DocumentType::cases(), 'value')),
            'parent_id' => 'nullable|numeric|exists:accounting_documents,id',
            'description1' => 'nullable|string',
            'description2' => 'nullable|string',
            'is_temporary' => 'nullable|in:0,1',
            'records' => 'required|array',
            'records.*.row_order' => 'nullable|numeric',
            'records.*.entity_type' => 'nullable|string|in:'.implode(',', EntitiesMap::allTableName()),
            'records.*.entity_id' => 'nullable|numeric',
            'records.*.account_id' => 'nullable|numeric|exists:accounting_accounts,code',
            'records.*.debtor_amount' => 'nullable|numeric',
            'records.*.creditor_amount' => 'nullable|numeric',
            'records.*.description' => 'nullable|max:4096',
        ];
    }

    public function attributes(): array
    {
        return [
            'doc_id' => 'شماره سند'
        ];
    }
}
