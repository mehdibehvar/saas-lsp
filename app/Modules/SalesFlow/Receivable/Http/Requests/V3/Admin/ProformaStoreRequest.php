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
            'installments' => 'nullable|required_if:is_installment,1|array',
            'installments.*.step' => 'numeric',
            'installments.*.due_date' => 'string|date',
            'installments.*.amount' => 'numeric',
            'is_sure' => 'required|boolean|in:1',
        ];
    }

    public function messages(): array
    {
        return [
            'isSure.required' => 'آیا از صدور پیش فاکتور اطمینان دارید؟',
            'isSure.in' => 'آیا از صدور پیش فاکتور اطمینان دارید؟',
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
