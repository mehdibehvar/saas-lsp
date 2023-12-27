<?php

namespace App\Modules\Marketing\Campaign\Http\Requests\V3\Client;

use App\Http\Requests\BaseRequest;

class CampaignUpdateRequest extends BaseRequest
{
    public function rules()
    {
        return [];
        /*return [
		'id' => 'required',
		'title' => 'required',
		'slug' => 'required',
		'landing_url' => 'required',
		'is_active' => 'required',
		'starts_at' => 'required',
		'ends_at' => 'required',
	];*/
    }
}
