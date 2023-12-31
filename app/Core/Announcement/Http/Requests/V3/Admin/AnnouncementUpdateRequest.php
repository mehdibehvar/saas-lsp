<?php

namespace App\Core\Announcement\Http\Requests\V3\Admin;

use App\Http\Requests\BaseRequest;

class AnnouncementUpdateRequest extends BaseRequest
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
