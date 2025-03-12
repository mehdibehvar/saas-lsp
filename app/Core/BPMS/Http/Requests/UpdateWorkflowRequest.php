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

use App\Core\BPMS\Entities\Workflow;
use App\Core\BPMS\Enums\WorkflowType;
use App\Http\Requests\BaseRequest;
use App\Modules\HR\Shared\Entities\Position;
use Illuminate\Validation\Rules\Unique;

class UpdateWorkflowRequest extends BaseRequest
{
    public function rules(): array
    {
        /** @var null|Workflow $workflow */
        $workflow      = request()->route('workflow');
        $positionTable = (new Position())->getTable();

        return [
            'name_fa' => 'required|string|max:512',
            'name_en' => [
                'required', 'string', 'max:256',
                (new Unique('bpms_workflows', 'name_en'))->ignore($workflow?->id)->whereNull('deleted_at'),
            ],
            'max_duration'               => 'required|numeric',
            'type'                       => 'required|in:' . implode(',', array_column(WorkflowType::cases(), 'value')),
            'allowed_initiators'         => 'nullable|array',
            'allowed_initiators.*'       => "numeric|exists:{$positionTable},id",
            'workflow_manager'           => 'required|numeric|exists:users,id',
            'merge_finals_in_one_column' => 'nullable|in:on',
            'duplicates_possible'         => 'nullable|in:on',
            'unique_id'                  => 'string|size:36',
        ];
    }

    public function attributes(): array
    {
        return [
            'allowed_initiators' => 'ایجاد کنندگان مجاز',
            'workflow_manager'   => 'مدیر فرایند',
            'name_en'            => 'نام',
        ];
    }
}
