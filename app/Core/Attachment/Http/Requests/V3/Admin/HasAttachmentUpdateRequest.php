<?php

namespace App\Core\Attachment\Http\Requests\V3\Admin;

use App\Http\Requests\BaseRequest;

class HasAttachmentUpdateRequest extends BaseRequest
{
    public function rules()
    {
        return [];
        /*return [
		'attachment_id' => 'required',
		'entity_id' => 'required',
		'entity_type' => 'required',
	];*/
    }
}
