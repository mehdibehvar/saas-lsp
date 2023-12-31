<?php

namespace App\Core\WpImporter\Http\Requests\V3\Client;

use App\Http\Requests\BaseRequest;

class ImportSiteUpdateRequest extends BaseRequest
{
    public function rules()
    {
        return [];
        /*return [
		'id' => 'required',
		'site_url' => 'required',
		'api_key' => 'required',
	];*/
    }
}
