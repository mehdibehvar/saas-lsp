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

class ProformaStoreRequest extends BaseRequest
{
    public function rules(): array
    {
        $productTable = (new Product())->getTable();

        return [
            'mobile'                  => 'required|mobile',
            'total_price'             => 'required|numeric|min:0',
            'final_price'             => 'required|numeric|min:0',
            'is_installment'          => 'required|in:0,1',
            'expires_at'              => 'required|date|after_or_equal:today',
            'discount_percentage'     => 'nullable|numeric|max:100',
            'entities'                => 'required|array',
            'entities.*.entity_type'  => "string|in:{$productTable}",
            'entities.*.entity_id'    => 'numeric|exists:' . $productTable . ',id',
            'installments'            => 'nullable|required_if:is_installment,1|array',
            'installments.*.step'     => 'numeric',
            'installments.*.date'     => 'string|date|after:today',
            'installments.*.amount'   => 'numeric|min:0',
            'is_sure'                 => 'required|boolean|in:1',
        ];
    }

    public function messages(): array
    {
        return [
            'is_sure.required' => 'پیش فاکتور را بررسی کرده و از ثبت آن مطمئن شوید',
            'is_sure.in'       => 'پیش فاکتور را بررسی کرده و از ثبت آن مطمئن شوید',
            'expires_at.after_or_equal' => 'مهلت پرداخت باید تاریخی مربوط به آینده باشد',
        ];
    }

    public function attributes(): array
    {
        return [
            'is_installment'   => 'روش پرداخت',
            'installment_data' => 'اطلاعات اقساط',
            'entities'         => 'محصولات',
            'expires_at'         => 'مهلت پرداخت',
        ];
    }
}
