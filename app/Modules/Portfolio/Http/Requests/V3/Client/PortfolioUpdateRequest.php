<?php

namespace App\Modules\Portfolio\Http\Requests\V3\Client;

use App\Http\Requests\BaseRequest;

class PortfolioUpdateRequest extends BaseRequest
{
    public function rules()
    {
        return [];
        /*return [
		'id' => 'required',
		'status' => 'required',
		'name' => 'required',
		'start_date' => 'required',
		'end_date' => 'required',
		'url' => 'required',
		'description' => 'required',
		'thumbnail_uri' => 'required',
		'video_uri' => 'required',
		'progress_percent' => 'required',
		'brand_id' => 'required',
	];*/
    }
}
