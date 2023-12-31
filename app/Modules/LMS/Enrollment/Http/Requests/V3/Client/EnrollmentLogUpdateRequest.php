<?php

namespace App\Modules\LMS\Enrollment\Http\Requests\V3\Client;

use App\Http\Requests\BaseRequest;

class EnrollmentLogUpdateRequest extends BaseRequest
{
    public function rules()
    {
        return [];
        /*return [
		'id' => 'required',
		'product_item_id' => 'required',
		'user_id' => 'required',
		'visit_count' => 'required',
	];*/
    }
}
