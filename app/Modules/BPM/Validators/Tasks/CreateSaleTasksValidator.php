<?php

namespace Modules\BPM\Validators\Tasks;


use Illuminate\Support\Facades\Validator;
use Services\Contracts\RequestValidator;

class CreateSaleTasksValidator extends RequestValidator
{
    public function hasErrors(): bool
    {
        $validation = Validator::make($this->requestData, [
            'src_product_id' => 'required|numeric|exists:products,id',
            'dst_product_id' => 'required|numeric|exists:products:id',
            'owner_ids' => 'required',
            'check' => 'required|numeric'
        ]);

        if ($validation->fails()) {
            $this->errors += $validation->errors()->all();
            return true;
        }

        return false;
    }
}
