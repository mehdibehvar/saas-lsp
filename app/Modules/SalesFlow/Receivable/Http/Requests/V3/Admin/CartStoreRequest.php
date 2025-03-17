<?php

declare(strict_types = 1);

/*
 * This file is part of the LSP API and Panels projects
 *
 * Copyright (c) >= 2023 LSP
 *
 * file that was distributed with this source code.
 *
 * Feel free to edit as you please, and have fun.
 * Please follow OOP, SOLID and linux philosophy in development and becarefull about anti-patterns
 *
 * @CTO Mehrdad Dadkhah <dadkhah.ir@gmail.com>
 */

namespace App\Modules\SalesFlow\Receivable\Http\Requests\V3\Admin;

use App\Http\Requests\BaseRequest;
use App\Modules\LMS\Product\Entities\Product;
use App\Modules\SalesFlow\Cart\Enums\CartType;

class CartStoreRequest extends BaseRequest
{
    public function rules(): array
    {
        $productTable = (new Product())->getTable();

        $types = implode(',', array_column(CartType::cases(), 'value'));
        return [
            'type'                    => 'required|in:'.$types,
            'mobile'                  => 'required|mobile',
            'total_price'             => 'required|numeric|min:0',
            'final_price'             => 'required|numeric|min:0',
            'is_installment'          => 'required|in:0,1',
            'expires_at'              => 'nullable|date|after_or_equal:today',
            'due_date'                => 'required_if:is_installment,0|date|after_or_equal:today',
            'discount_amount'         => 'nullable|numeric|min:0|max:' . $this->get('total_price'),
            'entities'                => 'required|array',
            'entities.*.entity_type'  => "required|string|in:{$productTable}",
            'entities.*.entity_id'    => 'required|numeric|exists:' . $productTable . ',id',
        ];
    }

    public function messages(): array
    {
        return [
            'is_sure.required' => 'پیش فاکتور را بررسی کرده و از ثبت آن مطمئن شوید.',
            'is_sure.in'       => 'پیش فاکتور را بررسی کرده و از ثبت آن مطمئن شوید.',
            'expires_at.after_or_equal' => 'مهلت پرداخت باید تاریخی بعد از امروز باشد.',
            'installments.*.date.after_or_equal' => 'تاریخ سررسید باید تاریخی بعد از امروز باشد.',
            'discount_amount.max' => 'میزان تخفیف نمی تواند بیشتر از مبلغ کل باشد.',
            'installments.*.amount' => 'مبلغ اقساط وارد شده نامعتبر می باشد.',
        ];
    }

    public function attributes(): array
    {
        return [
            'is_installment'        => 'روش پرداخت',
            'installment_data'      => 'اطلاعات اقساط',
            'entities'              => 'محصولات',
            'entities.*.entity_id'  => 'شناسه محصول',
            'expires_at'            => 'مهلت پرداخت',
            'due_date'              => 'تاریخ سررسید',
            'installments'          => 'اقساط',
            'installments.*.date'   => 'تاریخ سررسید',
            'discount_amount'       => 'میزان تخفیف',
        ];
    }

    public function withValidator($validator)
    {
        if (CartType::tryFrom($this->type) === CartType::PROFORMA) {
            $rules = [
                'installments'            => 'nullable|required_if:is_installment,1|array|max:60',
                'installments.*.step'     => 'required|numeric',
                'installments.*.date'     => 'required|string|date|after_or_equal:today',
                'installments.*.amount'   => 'required|numeric|min:0',
                'is_sure'                 => 'required|boolean|in:1',
            ];
        }

        $validator->addRules($rules);
    }
}
