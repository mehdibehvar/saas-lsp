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

namespace App\Core\BPMS\Validators;

use App\Core\BPMS\Enums\DelayedActionType;
use App\Core\BPMS\Enums\StatePosition;
use App\Http\Requests\BaseRequest;

class UpdateStateRequest extends BaseRequest
{
    public function rules(): array
    {
        return [
            'name_fa'  => 'required|string|max:512',
            'name_en'  => 'required|string|max:256',
            'position' => [
                'required',
                'in:' . implode(',', array_column(StatePosition::cases(), 'value')),
            ],
            'delayed_action_type' => [
                'nullable',
                'in:' . implode(',', array_column(DelayedActionType::cases(), 'value')),
            ],
            'max_delayed_in_hour' => 'required|numeric',
            'color'               => 'required|string',
            'docs'                => 'nullable|string',
            'max_duration'        => 'required|numeric',
            'allowed_owners'      => 'required|array',
            'allowed_owners.*'    => 'numeric|exists:hr_positions,id',
            'is_active'           => 'nullable|in:on',
            'order'               => 'required|numeric',
        ];
    }

    public function attributes(): array
    {
        return [
            'delayed_action_type' => 'نوع اقدام خودکار',
            'max_delayed_in_hour' => 'میزان عقب افتادگی تسک',
            'docs'                => 'توضیحات',
            'order'               => 'ترتیب نمایش',
            'allowed_owners'      => 'افراد مجاز',
        ];
    }
}
