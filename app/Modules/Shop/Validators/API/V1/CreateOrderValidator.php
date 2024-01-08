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

namespace App\Modules\Shop\Validators\API\V1;

use App\Core\General\Contracts\EntityValidator;

class CreateOrderValidator extends EntityValidator
{
    public function rules(): array
    {
        return [
            'cart_id'    => 'required|exists:salesflow_carts,id',
            'payment_id' => 'required|exists:salesflow_payments,id',
            'pay_amount' => 'required|numeric',
            'address'    => 'required|array',
            'payload'    => 'nullable|array',
        ];
    }
}
