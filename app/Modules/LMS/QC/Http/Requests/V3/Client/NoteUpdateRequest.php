<?php

namespace App\Modules\LMS\QC\Http\Requests\V3\Client;

use App\Http\Requests\BaseRequest;

class NoteUpdateRequest extends BaseRequest
{
    public function rules()
    {
        return [];
        /*return [
		'id' => 'required',
		'user_id' => 'required',
		'item_id' => 'required',
		'second' => 'required',
		'note' => 'required',
		'vote_sum' => 'required',
		'shared' => 'required',
	];*/
    }
}
