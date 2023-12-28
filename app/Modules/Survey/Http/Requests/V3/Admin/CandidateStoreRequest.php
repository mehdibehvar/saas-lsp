<?php

namespace App\Modules\Survey\Http\Requests\V3\Admin;

use App\Http\Requests\BaseRequest;

class CandidateStoreRequest extends BaseRequest
{
    public function rules()
    {
        return [];
        /*return [
		'id' => 'required',
		'title' => 'required',
		'content' => 'required',
	];*/
    }
}
