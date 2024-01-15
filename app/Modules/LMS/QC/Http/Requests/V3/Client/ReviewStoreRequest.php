<?php

namespace App\Modules\LMS\QC\Http\Requests\V3\Client;

use App\Http\Requests\BaseRequest;

class ReviewStoreRequest extends BaseRequest
{
    public function rules()
    {
        return [
            'product_id' => 'required|exists:lms_products,id',
            'item_id' => 'required|exists:lms_product_items,id',
            'rate' => 'required_without:comment|numeric',
            'comment' => 'required_without:rate|string:min:3',
        ];
    }
}
