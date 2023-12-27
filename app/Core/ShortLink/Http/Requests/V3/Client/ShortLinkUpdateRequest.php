<?php

namespace App\Core\ShortLink\Http\Requests\V3\Client;

use App\Http\Requests\BaseRequest;

class ShortLinkUpdateRequest extends BaseRequest
{
    public function rules()
    {
        return [];
        /*return [
		'id' => 'required',
		'provider_id' => 'required',
		'slug' => 'required',
		'url' => 'required',
		'short_url' => 'required',
	];*/
    }
}
