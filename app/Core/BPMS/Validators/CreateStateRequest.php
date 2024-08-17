<?php

namespace App\Core\BPMS\Validators;

use App\Core\BPMS\Enums\DelayedActionType;
use App\Core\BPMS\Enums\StatePosition;
use App\Http\Requests\BaseRequest;

class CreateStateRequest extends BaseRequest
{
    public function rules(): array
    {
        return [
            'name_fa' => 'required|string|max:512',
            'name_en' => 'required|string|max:256',
            'position' => [
                'required',
                'in:'.implode(',', array_column(StatePosition::cases(), 'value'))
            ],
            'delayed_action_type' => [
                'nullable',
                'in:'.implode(',', array_column(DelayedActionType::cases(), 'value'))
            ],
            'max_delayed_in_hour' => 'required|numeric',
            'color' => 'required|string',
            'docs' => 'nullable|string',
            'max_duration' => 'required|numeric',
            'allowed_owners' => 'required|array',
            'allowed_owners.*' => 'string|exists:hr_positions,name_en',
            'is_active' => 'nullable|in:on',
            'order' => 'required|numeric',
        ];
    }

    public function attributes(): array
    {
        return [
            'delayed_action_type' => 'نوع اقدام خودکار',
            'max_delayed_in_hour' => 'میزان عقب افتادگی تسک',
            'docs'                => 'توضیحات',
            'order'               => 'ترتیب نمایش',
        ];
    }
}
