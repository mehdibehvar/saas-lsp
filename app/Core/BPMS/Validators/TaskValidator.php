<?php

namespace App\Core\BPMS\Validators;

use App\Core\BPMS\DTOs\TaskDTO;
use App\Core\BPMS\Entities\Task;
use App\Core\BPMS\Entities\Workflow;
use App\Core\BPMS\Enums\TaskPriority;
use App\Core\General\Contracts\EntityValidator;

class TaskValidator extends EntityValidator
{
    public function rules(): array
    {
        $entityType = $this->get('entity_type');
        /* @var Workflow $workflow */
        $workflow = request()->route('workflow');

        return array_merge(
            [
                'owner' => 'required|numeric|exists:users,id',
                'priority' => 'required|string|in:' . implode(',', array_column(TaskPriority::cases(), 'value')),
                'next_followup_date' => 'required|date',
                'description' => 'nullable|max:512',
                'entity_type' => 'required|string|in:lms_products,hlms_courses,shop_products,survey_answersheets',
                'entity_id' => "required|numeric|exists:$entityType,id",
                'user' => 'nullable|integer|exists:users,id',
                'full_name' => 'required|string|max:128',
                'mobile' => 'required|mobile',
                'email' => "nullable|email|max:255",
                'state' => 'required|numeric|exists:bpms_workflow_states,id',
                'variable_values' => 'nullable|array',
            ],
             $workflow->variablesValidation('variable_values.')
        );
    }

    public function messages(): array
    {
        /* @var Workflow $workflow */
        $workflow = request()->route('workflow');

        return $workflow->errorMessagesVariablesValidation('variable_values.');
    }

    public function hasCustomError(): bool
    {
        /* @var Workflow $workflow */
        $workflow = request()->route('workflow');
        /* @var Task $task */
        $task = request()->route('task');

        $taskData = (new TaskDTO($this->get('full_name'), $this->get('mobile')))
            ->setUserId($this->get('user'))
            ->setEntityType($this->get('entity_type'))
            ->setEntityId($this->get('entity_id'))
            ->setEmail($this->get('email'));
        if ($workflow->prevent_duplicates && !is_null($duplicateTask = $workflow->isThereATask($taskData, $task?->id))) {
            $errorMessage = 'پیش از این یک تسک تکراری با مشخصات زیر در سیستم ثبت شده است و امکان ثبت تکراری وجود ندارد: <br />';
            $errorMessage .= "$duplicateTask->full_name / $duplicateTask->mobile / $duplicateTask->email <br />";
            $errorMessage .= "{$duplicateTask->workflow->name_fa} : {$duplicateTask->current_state_position->toPersian()} : {$duplicateTask->getEntityTitle()} <br />";
            $errorMessage .= sprintf('مسئول تسک: %s', $duplicateTask->owner?->display_name);
            $errorMessage .= sprintf('| %d پیگیری انجام شده <br />', $duplicateTask->followup_count);
            $errorMessage .= sprintf('آخرین پیگیری %s بوده است.', nice_date($duplicateTask->next_followup_date));
            $errorMessage .= '<button type="button" class="btn btn-outline-danger py-3 sm me-auto" ';
            $errorMessage .= 'data-jsc="ajax-request" data-after-success="replace" data-target="#task-details" data-ajax=\'';
            $errorMessage .= '{"route": "' . route('bpms.workflow.followup.modal', $duplicateTask->id) . '"}\'';
            $errorMessage .= sprintf('">%s</button>', 'مشاهده تسک تکراری');

            $this->setError($errorMessage);

            return true;
        }

        return false;
    }
}
