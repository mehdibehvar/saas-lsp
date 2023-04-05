<?php

namespace App\Modules\Accounting\Validators;

use App\Core\General\Contracts\EntityValidator;
use App\Modules\Accounting\Enums\CodingNodeType;
use App\Modules\Accounting\Enums\CodingNodeBesOrBed;

class AccountingCodingNodeValidator extends EntityValidator
{
    public function rules(): array
    {
        return [
            'title' => 'required|string|max:256',
            'code' => 'required|string|max:32',
            'editable' => 'nullable|in:on',
            'type' => 'required|in:'.implode(',', array_column(CodingNodeType::cases(), 'value')),
            'bed_or_bes' => 'nullable|in:'.implode(',', array_column(CodingNodeBesOrBed::cases(), 'value')),
        ];
    }
}
