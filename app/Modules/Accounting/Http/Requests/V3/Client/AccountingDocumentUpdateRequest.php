<?php

namespace App\Modules\Accounting\Http\Requests\V3\Client;

use App\Http\Requests\BaseRequest;

class AccountingDocumentUpdateRequest extends BaseRequest
{
    public function rules()
    {
        return [];
        /*return [
		'id' => 'required',
		'doc_id' => 'required',
		'type' => 'required',
		'is_temporary' => 'required',
	];*/
    }
}
