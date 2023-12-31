<?php

namespace App\Modules\Messenger\React\Http\Requests\V3\Client;

use App\Http\Requests\BaseRequest;

class ReactionUpdateRequest extends BaseRequest
{
    public function rules()
    {
        return [];
        /*return [
		'id' => 'required',
		'user_id' => 'required',
		'reactable_type' => 'required',
		'reactable_id' => 'required',
	];*/
    }
}
