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

namespace App\Core\BPMS\Http\Requests;

use App\Core\BPMS\Services\DistributionTask\DatetimeSelector\DatetimeSelectorMap;
use App\Core\BPMS\Services\DistributionTask\OwnerSelector\OwnerSelectorMap;
use App\Http\Requests\BaseRequest;

class ManualDistributionRequest extends BaseRequest
{
    public function rules(): array
    {
        $ownerSelectors    = implode(',', array_column(OwnerSelectorMap::cases(), 'value'));
        $datetimeSelectors = implode(',', array_column(DatetimeSelectorMap::cases(), 'value'));

        return [
            'task_ids'          => 'required|string',
            'owners'            => 'required|array',
            'owners.*'          => 'numeric|exists:users,id',
            'verify'            => 'required|in:on',
            'pinned'            => 'nullable|in:on',
            'owner_selector'    => "required|in:{$ownerSelectors}",
            'datetime_selector' => "required|in:{$datetimeSelectors}",
        ];
    }

    public function messages(): array
    {
        return [
            'task_ids.required'          => 'تسکی برای توزیع انتخاب نکرده اید',
            'owners.required'            => 'دریافت کنندگان را انتخاب کنید',
            'verify.required'            => 'لطفا تیک اطمینان از توزیع را بزنید',
            'owner_selector.required'    => 'الگوریتم انتخاب دریافت کننده تسک را انتخاب کنید',
            'datetime_selector.required' => 'الگوریتم انتخاب زمان توزیع را انتخاب کنید',
        ];
    }
}
