<?php

namespace App\Core\GalleryImage\Http\Requests\V3\Client;

use App\Http\Requests\BaseRequest;

class GalleryImageUpdateRequest extends BaseRequest
{
    public function rules()
    {
        return [];
        /*return [
		'id' => 'required',
		'entity_type' => 'required',
		'entity_id' => 'required',
		'is_main' => 'required',
	];*/
    }
}
