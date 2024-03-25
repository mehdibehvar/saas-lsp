<?php

namespace App\Core\BPMS\Validators;

use App\Core\BPMS\DTOs\TaskDTO;
use App\Core\BPMS\Entities\Workflow;
use App\Core\General\Contracts\EntityValidator;

class WorkflowFormValidator extends EntityValidator
{
    public function rules(): array
    {
        $entity_type = $this->get('entity_type');
        $emailRule = setting('crm_has_email_field', false) ? 'required' : 'nullable';
        /** @var Workflow $workflow */
        $workflow = request()->route('workflow');
        $exists = $entity_type ? "exists:$entity_type,id" : '';

        return array_merge(
            [
                'entity_type' => 'nullable|string|in:lms_products,hlms_courses,shop_products,survey_answersheets',
                'entity_id' => "nullable|numeric|$exists",
                'full_name' => 'required|string|max:128',
                'mobile' => 'required|mobile',
                'email' => "$emailRule|email|max:255",
                'variable_values' => 'nullable|array',
//                'time2call' => 'required|string',
                'sourceType' => 'nullable|string',
                'sourceId' => 'nullable|numeric',
                'description' => 'nullable|max:512',
            ],
            $workflow->variablesValidation('variable_values.', true)
        );
    }

    public function messages(): array
    {
        /** @var Workflow $workflow */
        $workflow = request()->route('workflow');

        return array_merge(
            ['time2call.required' => 'لطفا مشخص کنید که در چه ساعتی با شما تماس بگیریم.'],
            $workflow->errorMessagesVariablesValidation('variable_values.', true)
        );
    }

    public function hasCustomError(): bool
    {
        /** @var Workflow $workflow */
        $workflow = request()->route('workflow');

//        if ($workflow->isTimeToCallOutOfRange($this->get('time2call'))) {
//            $this->setError('متاسفانه در این بازه زمانی امکان پیگیری درخواست شما وجود ندارد.');
//            return true;
//        }

        $taskData = (new TaskDTO($this->get('full_name'), (string)$this->get('mobile')))
            ->setEntityType($this->get('entity_type'))
            ->setEntityId($this->get('entity_id'))
            ->setEmail($this->get('email'));
        if ($workflow->prevent_duplicates && !is_null($workflow->isThereATask($taskData))) {
            $this->setError('درخواست شما پیش از این ثبت شده است');

            return true;
        }

        return false;
    }
}
