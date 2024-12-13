<?php

namespace App\Modules\SalesFlow\Receivable\Http\Requests\V3\Admin;

use App\Http\Requests\BaseRequest;
use App\Modules\LMS\Product\Entities\Product;

class ProformaStoreRequest extends BaseRequest
{
    public function rules(): array
    {
        $productTable = (new Product())->getTable();

        return [
			'mobile' => "required|mobile",
            'total_price' => 'required|numeric',
            'final_price' => 'required|numeric',
            'is_installment' => 'required|in:0,1',
            'expires_at' => 'required|date',
            'discount_percentage' => 'nullable|numeric',
            'entities' => 'required|array',
            'entities.*.entity_type' => "string|in:{$productTable}",
            'entities.*.entity_id' => 'numeric|exists:' . $productTable . ',id',
            'installment_data' => 'nullable|required_if:is_installment,1|array',
            'installment_data.installments' => 'array',
            'installment_data.installments.*.step' => 'numeric',
            'installment_data.installments.*.due_date' => 'string|date',
            'installment_data.installments.*.amount' => 'numeric',
        ];
    }

    public function messages(): array
    {
        return [

        ];
    }

    public function attributes(): array
    {
        return [
            'is_installment' => 'روش پرداخت',
            'installment_data' => 'اطلاعات اقساط',
            'entities' => 'محصولات'
        ];
    }
}
