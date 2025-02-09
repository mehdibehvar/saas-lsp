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

use App\Core\BPMS\Entities\Task;
use App\Core\BPMS\Entities\Workflow;
use App\Core\BPMS\Enums\TaskPriority;
use App\Core\BPMS\Utilities\VariableValidation;
use App\Http\Requests\BaseRequest;
use App\Modules\HLMS\Entities\Course;
use App\Modules\LMS\Product\Entities\Product;
use App\Modules\Shop\Entities\Product as ShopProduct;
use App\Modules\Survey\Entities\Survey;

class UpdateTaskRequest extends BaseRequest
{
    public function rules(): array
    {
        $entityType = $this->get('entity_type');

        /** @var Workflow $workflow */
        $workflow = request()->route('workflow');

        /** @var Task $task */
        $task             = request()->route('task');
        $validEntityTypes = implode(',', $this->getValidEntityTypes());

        return array_merge(
            [
                // Prevent the change of the owner
                'owner'    => "required|numeric|in:{$task->owner_id}",
                'priority' => [
                    'required',
                    'string',
                    'in:' . implode(',', array_column(TaskPriority::cases(), 'value')),
                ],
                'next_followup_date' => 'required|date|after_or_equal:now',
                'description'        => 'nullable|max:512',
                'entity_type'        => [
                    'required',
                    'string',
                    "in:{$validEntityTypes}",
                ],
                'entity_id'       => "required|numeric|exists:{$entityType},id",
                'user'            => 'nullable|integer|exists:users,id',
                'full_name'       => 'required|string|max:128',
                'mobile'          => 'required|mobile',
                'email'           => 'nullable|email|max:255',
                'state'           => 'required|numeric|exists:bpms_workflow_states,id',
                'variable_values' => 'nullable|array',
                'pinned'          => 'nullable|in:on',
            ],
            (new VariableValidation($workflow, 'variable_values.'))->vars(),
        );
    }

    public function messages(): array
    {
        /** @var Workflow $workflow */
        $workflow = request()->route('workflow');

        return array_merge(
            (new VariableValidation($workflow, 'variable_values.'))->errors(),
            [
                'entity_type.required' => 'انتخاب محصول الزامی می باشد.',
                'entity_id.required'   => 'انتخاب محصول الزامی می باشد.',
                'owner.in'             => trans('bpms::error-messages.cannot_change_follower'),
                'next_followup_date.after_or_equal'   => 'زمان پیگیری بعدی باید تاریخی برابر یا بعد از هم اکنون باشد.',
            ]
        );
    }

    private function getValidEntityTypes(): array
    {
        return [
            (new Product())->getMorphClass(),
            (new ShopProduct())->getMorphClass(),
            (new Course())->getMorphClass(),
            (new Survey())->getMorphClass(),
        ];
    }
}
