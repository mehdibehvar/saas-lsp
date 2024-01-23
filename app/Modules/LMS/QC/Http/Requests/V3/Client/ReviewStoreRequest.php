<?php

namespace App\Modules\LMS\QC\Http\Requests\V3\Client;

use App\Http\Requests\BaseRequest;

class ReviewStoreRequest extends BaseRequest
{
    public function rules()
    {
        return [
            'entity_type' => 'required',
            'entity_id' => "required|exists:{$this->entity_type},id",
            'rate' => 'required_without:comment|numeric',
            'comment' => 'required_without:rate|string:min:3',
        ];
    }

    protected function prepareForValidation()
    {
        $identifier = $this->except(['rate', 'comment']);
        if (count($identifier) != 1 || ! str(key($identifier))->contains('_id')) {
            $this->throwExceptionResponse([]);
        }
        $this->merge([
            'entity_type' => str(key($identifier))->replace('_id', '')->value(),
            'entity_id' => reset($identifier)
        ]);
    }
}
