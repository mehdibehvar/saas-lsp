<?php

namespace App\Core\WpImporter\Http\Requests\V3\Client;

use App\Http\Requests\BaseRequest;

class ImportLogUpdateRequest extends BaseRequest
{
    public function rules()
    {
        return [];
        /*return [
		'id' => 'required',
		'site_id' => 'required',
		'resource_id' => 'required',
		'resource_type' => 'required',
	];*/
    }
}
