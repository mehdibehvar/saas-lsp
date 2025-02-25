<?php

namespace App\Modules\SalesFlow\Cart\Http\Requests\V3\Client;

use App\Http\Requests\BaseRequest;

class CouponCheckRequest extends BaseRequest
{

    protected $stopOnFirstFailure = true;
    public function rules()
    {
        return [
            'coupon' => ['required', 'string'],
            'entity_type' => ['bail', 'required', 'string', 'tableName'],
            'entity_id' => ['bail', 'required', 'integer', "exists:{$this->entity_type},id"],
        ];
    }

    public function attributes()
    {
        return [
            'coupon' => 'کدتخفیف',
            'entity_type' => 'محصول',
            'entity_id' => 'محصول',
        ];
    }
}
