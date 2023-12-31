<?php

namespace App\Modules\Accounting\Http\Requests\V3\Client;

use App\Http\Requests\BaseRequest;

class AccountingRecordUpdateRequest extends BaseRequest
{
    public function rules()
    {
        return [];
        /*return [
		'id' => 'required',
		'document_id' => 'required',
		'creditor_amount' => 'required',
		'debtor_amount' => 'required',
		'row_order' => 'required',
	];*/
    }
}
