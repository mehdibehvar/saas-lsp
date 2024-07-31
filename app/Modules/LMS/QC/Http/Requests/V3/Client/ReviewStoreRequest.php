<?php

namespace App\Modules\LMS\QC\Http\Requests\V3\Client;

use App\Http\Requests\BaseRequest;

class ReviewStoreRequest extends BaseRequest
{
    public function rules()
    {
        $rules = [
            'entity_type' => 'required|in:lms_product_items',
            'rate' => 'required_without:comment|numeric',
            'comment' => 'required_without:rate|string:min:3',
        ];

        if (in_array($this->entity_type, ['lms_product_items'])) {
            $rules['entity_id'] = "required|exists:{$this->entity_type},id";
        }

        return $rules;
    }
}
