<?php

namespace App\Core\BI\Http\Requests\V3\Client;

use App\Http\Requests\BaseRequest;

class DashboardUpdateRequest extends BaseRequest
{
    public function rules()
    {
        return [];
        /*return [
		'id' => 'required',
		'slug' => 'required',
		'name_fa' => 'required',
		'name_en' => 'required',
		'order' => 'required',
		'is_active' => 'required',
		'show_in_menu' => 'required',
		'allowed_roles' => 'required',
		'allowed_users' => 'required',
	];*/
    }
}
