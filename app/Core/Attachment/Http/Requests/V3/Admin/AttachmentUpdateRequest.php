<?php

namespace App\Core\Attachment\Http\Requests\V3\Admin;

use App\Http\Requests\BaseRequest;

class AttachmentUpdateRequest extends BaseRequest
{
    public function rules()
    {
        return [];
        /*return [
		'id' => 'required',
		'size' => 'required',
		'type' => 'required',
		'created_by' => 'required',
	];*/
    }
}
