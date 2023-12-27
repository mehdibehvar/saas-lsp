<?php

namespace App\Core\Persona\Http\Requests\V3\Admin;

use App\Http\Requests\BaseRequest;

class PersonaUpdateRequest extends BaseRequest
{
    public function rules()
    {
        return [];
        /*return [
		'id' => 'required',
		'name' => 'required',
		'description' => 'required',
		'is_active' => 'required',
	];*/
    }
}
