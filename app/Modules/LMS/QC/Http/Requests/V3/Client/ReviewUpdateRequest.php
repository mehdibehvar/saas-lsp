<?php

namespace App\Modules\LMS\QC\Http\Requests\V3\Client;

use App\Http\Requests\BaseRequest;

class ReviewUpdateRequest extends BaseRequest
{
    public function rules()
    {
        return [];
        /*return [
		'id' => 'required',
		'user_id' => 'required',
		'status' => 'required',
	];*/
    }
}
