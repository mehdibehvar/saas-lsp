<?php

namespace App\Http\Requests;

class BaseSignalRequest extends BaseRequest
{
    public function rules()
    {
        $reactionTypes = array_keys($this->route()->getController()->getRepository()->getModel()::reactionOptions());

        return [
            'type' => ['required', 'in:'.implode(',', $reactionTypes)],
            'value' => ['sometimes', 'integer']
        ];
    }
}
