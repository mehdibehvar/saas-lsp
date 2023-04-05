<?php

namespace App\Modules\Accounting\Validators;

use App\Core\General\Contracts\EntityValidator;
use App\Modules\Accounting\Enums\CodingNodeType;
use App\Modules\Accounting\Enums\CodingNodeSide;
use Illuminate\Validation\Rule;

class AccountingCodingNodeValidator extends EntityValidator
{
    public function rules(): array
    {
        $node = request()->route('accountingCodingNode');

        return [
            'code' => [
                'required', 'string', 'max:32',
                Rule::unique('accounting_coding_nodes', 'code')->ignore($node->code ?? null, 'code'),
            ],
            'parent_code' => 'nullable|exists:accounting_coding_nodes,code',
            'title' => 'required|string|max:256',
            'editable' => 'nullable|in:on',
            'type' => 'required|in:'.implode(',', array_column(CodingNodeType::cases(), 'value')),
            'side' => 'nullable|in:'.implode(',', array_column(CodingNodeSide::cases(), 'value')),
        ];
    }
}
