<?php

namespace App\Core\BPMS\Shared\Validators\Tasks;


use App\Core\General\Contracts\EntityValidator;

class CreateSaleTasksValidator extends EntityValidator
{
    public function rules(): array
    {
        return [
            'src_product_id' => 'required|numeric|exists:products,id',
            'dst_product_id' => 'required|numeric|exists:products:id',
            'owner_ids' => 'required',
            'check' => 'required|numeric'
        ];
    }
}
