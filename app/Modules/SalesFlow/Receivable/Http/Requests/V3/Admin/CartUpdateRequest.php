<?php

declare(strict_types=1);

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
use App\Modules\SalesFlow\Cart\Enums\CartStatus;

class CartUpdateRequest extends BaseRequest
{
    public function rules(): array
    {
        $status = implode(',', [CartStatus::PENDING->value, CartStatus::CANCELED->value]);
        return [
            'status' => 'required|in:'.$status,
            'comment' => 'required_if:status,'.CartStatus::CANCELED->value.'|nullable|string',
        ];
    }

    public function messages()
    {
        return [
            'comment.required_if' => 'نوشتن توضیحات جهت رد پیش فاکتور الزامی است.',
        ];
    }

    public function attributes(): array
    {
        return [
            'status' => 'وضعیت',
            'comment' => 'توضیح',
        ];
    }
}
