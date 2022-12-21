<?php

namespace Modules\BPM\Validators\Tasks;


use Illuminate\Support\Facades\Validator;
use Core\Contracts\EntityValidator;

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
