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

namespace App\Core\Notify\Http\Requests\V3\Admin;

use App\Core\Notify\Entities\SmsCodeConfig;
use App\Core\Notify\Enums\SmsCodeTargetEvent;
use App\Http\Requests\BaseRequest;
use App\Modules\LMS\Product\Entities\Product;
use Illuminate\Validation\Rule;

class SmsCodeUpdateRequest extends BaseRequest
{
    public function rules()
    {
        $lmsProductTable    = (new Product())->getTable();
        $smsCodeConfigTable = (new SmsCodeConfig())->getTable();

        return [
            'code' => [
                'required',
                'numeric',
                Rule::unique($smsCodeConfigTable, 'code')
                    ->whereNull('deleted_at')
                    ->ignore($this->route('id')),
            ],
            'target_event'      => 'required|string|in:' . implode(',', array_column(SmsCodeTargetEvent::cases(), 'value')),
            'description'       => 'nullable|string|max:200',
            'entity_id'         => "required|exists:{$lmsProductTable},id",
            'entity_type'       => "nullable|string|in:{$lmsProductTable}",
            'reply_text'        => 'required|string|min:10|max:603',
            'user_registration' => 'nullable|in:on',
        ];
    }

    public function attributes()
    {
        return [
            'entity_id'    => 'محصول آموزشی',
            'reply_text'   => 'متن پاسخ به کاربر',
            'target_event' => 'اقدام',
        ];
    }
}
