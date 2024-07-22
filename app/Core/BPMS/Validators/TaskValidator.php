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

use App\Core\BPMS\DTOs\TaskDTO;
use App\Core\BPMS\Entities\Task;
use App\Core\BPMS\Entities\Workflow;
use App\Core\BPMS\Enums\TaskPriority;
use App\Core\BPMS\Events\DuplicateTaskRequested;
use App\Core\BPMS\Repositories\TaskRepository;
use App\Core\General\Contracts\EntityValidator;
use App\Core\General\Services\ResponseFactory\WebResponse;
use Illuminate\Support\Facades\Auth;

class TaskValidator extends EntityValidator
{
    public function rules(): array
    {
        $entityType = $this->get('entity_type');

        /** @var Workflow $workflow */
        $workflow = request()->route('workflow');

        return array_merge(
            [
                'owner'    => 'required|numeric|exists:users,id',
                'priority' => [
                    'required',
                    'string',
                    'in:' . implode(',', array_column(TaskPriority::cases(), 'value')),
                ],
                'next_followup_date' => 'required|date',
                'description'        => 'nullable|max:512',
                'entity_type'        => [
                    'required',
                    'string',
                    'in:lms_products,hlms_courses,shop_products,survey_answersheets',
                ],
                'entity_id'       => "required|numeric|exists:{$entityType},id",
                'user'            => 'nullable|integer|exists:users,id',
                'full_name'       => 'required|string|max:128',
                'mobile'          => 'required|mobile',
                'email'           => 'nullable|email|max:255',
                'state'           => 'required|numeric|exists:bpms_workflow_states,id',
                'variable_values' => 'nullable|array',
            ],
            $workflow->variablesValidation('variable_values.')
        );
    }

    public function messages(): array
    {
        /** @var Workflow $workflow */
        $workflow = request()->route('workflow');

        return array_merge(
            $workflow->errorMessagesVariablesValidation('variable_values.'),
            [
                'entity_type.required' => 'انتخاب محصول الزامی می باشد.',
                'entity_id.required'   => 'انتخاب محصول الزامی می باشد.',
            ]
        );
    }

    public function hasCustomError(): bool
    {
        /** @var Workflow $workflow */
        $workflow = request()->route('workflow');

        /** @var Task $task */
        $task = request()->route('task');

        $taskData             = new TaskDTO($this->get('full_name'), (string) $this->get('mobile'));
        $taskData->userId     = $this->get('user');
        $taskData->entityType = $this->get('entity_type');
        $taskData->entityId   = $this->get('entity_id');
        $taskData->email      = $this->get('email');

        $duplicatedTask = resolve(TaskRepository::class)
            ->isThereATask($workflow, $taskData, $task?->id)
        ;
        if ($workflow->prevent_duplicates && null === $task && null !== $duplicatedTask) {
            $applicant     = Auth::user();
            $description = sprintf(
                '%s در فرم %s مجددا برای این تسک با اطلاعات زیر درخواست داده است.',
                $applicant?->full_name ?? $taskData->fullName,
                $workflow->name_fa
            );
            event(new DuplicateTaskRequested($duplicatedTask, $taskData, $description));
            $this->setError(
                WebResponse::viewRender(
                    'modules.bpms.components._task-error-message',
                    compact('duplicatedTask')
                )
            );

            return true;
        }

        return false;
    }
}
