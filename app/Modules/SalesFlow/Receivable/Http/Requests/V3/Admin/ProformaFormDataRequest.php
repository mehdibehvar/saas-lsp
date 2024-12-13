<?php

namespace App\Modules\SalesFlow\Receivable\Http\Requests\V3\Admin;

use App\Http\Requests\BaseRequest;
use App\Modules\LMS\Product\Entities\Product;

class ProformaFormDataRequest extends BaseRequest
{
    protected function prepareForValidation()
    {
        $this->merge(['mobile' => $this->route('mobile')]);
    }

    public function rules(): array
    {
        return [
			'mobile' => 'required|mobile',
        ];
    }
}
