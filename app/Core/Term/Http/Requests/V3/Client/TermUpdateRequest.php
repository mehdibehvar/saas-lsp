<?php

namespace App\Core\Term\Http\Requests\V3\Client;

use App\Http\Requests\BaseRequest;

class TermUpdateRequest extends BaseRequest
{
    public function rules()
    {
        return [];
        /*return [
		'id' => 'required',
		'type' => 'required',
		'slug' => 'required',
		'name_en' => 'required',
		'name_fa' => 'required',
		'module' => 'required',
		'created_at' => 'required',
		'updated_at' => 'required',
	];*/
    }
}
