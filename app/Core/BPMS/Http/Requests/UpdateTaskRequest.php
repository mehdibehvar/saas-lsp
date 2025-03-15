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
use App\Core\User\Entities\User;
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
        $userTable = (new User())->getTable();

        /** @var Workflow $workflow */
        $workflow = request()->route('workflow');

        /** @var Task $task */
        $task             = request()->route('task');
        $validEntityTypes = implode(',', $this->getValidEntityTypes());

        return array_merge(
            [
                // Prevent the change of the owner, next_followup_date, state, priority, pinned
                'owner' => "nullable|in:{$task->owner_id}",
                'state' => "nullable|in:{$task->state_id}",
                'next_followup_date' => "nullable|in:{$task->next_followup_date?->format('Y-m-d H:i:s')}",
                'priority' => ['nullable', 'in:'.$task->priority->value],

                'description'        => 'nullable|max:512',
                'entity_type'        => [
                    'required',
                    'string',
                    "in:{$validEntityTypes}",
                ],
                'entity_id'       => "required|numeric|exists:{$entityType},id",
                'user'            => "nullable|integer|exists:{$userTable},id",
                'full_name'       => 'required|string|max:128',
                'mobile'          => 'required|mobile',
                'email'           => 'nullable|email|max:255',
                'variable_values' => 'nullable|array',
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
                'next_followup_date.after_or_equal'   => 'زمان پیگیری بعدی باید تاریخی برابر یا بعد از هم اکنون باشد.',

                'owner.*'   => trans('bpms::error-messages.cannot_change_follower'),
                'state.*'   => trans('bpms::error-messages.cannot_change_state'),
                'next_followup_date.*'   => trans('bpms::error-messages.cannot_change_next_followup_date'),
                'priority.*'   => trans('bpms::error-messages.cannot_change_priority'),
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
