<?php

namespace App\Core\Quiz\Http\Requests\V3\Client;

use App\Http\Requests\BaseRequest;

class AnswersheetStoreRequest extends BaseRequest
{
    public function rules()
    {
        return [
            'quiz_id' => 'required',
        ];
    }
}
