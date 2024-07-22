<?php

declare(strict_types=1);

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
use App\Core\BPMS\Entities\Workflow;
use App\Core\BPMS\Events\DuplicateTaskRequested;
use App\Core\BPMS\Repositories\TaskRepository;
use App\Core\General\Contracts\EntityValidator;
use App\Modules\HLMS\Entities\Course;
use App\Modules\LMS\Product\Entities\Product;
use App\Modules\Shop\Entities\Product as ShopProduct;
use App\Modules\Survey\Entities\Survey;
use Illuminate\Support\Facades\Auth;

class WorkflowFormValidator extends EntityValidator
{
    private const INVALID_PRODUCT = 'محصول انتخاب شده معتبر نمی باشد';

    public function rules(): array
    {
        $entityType = $this->get('entity_type');
        $emailRule  = setting('crm_has_email_field', false) ? 'required' : 'nullable';

        /** @var Workflow $workflow */
        $workflow         = request()->route('workflow');
        $exists           = \is_string($entityType) ? "exists:{$entityType},id" : '';
        $validEntityTypes = implode(',', $this->getValidEntityTypes());

        return array_merge(
            [
                'entity_type'     => "nullable|string|in:{$validEntityTypes}",
                'entity_id'       => "nullable|numeric|{$exists}",
                'full_name'       => 'required|string|max:128',
                'mobile'          => 'required|string|mobile',
                'email'           => "{$emailRule}|string|email|max:255",
                'variable_values' => 'nullable|array',
                // 'time2call' => 'required|string',
                'sourceType'  => 'nullable|string',
                'sourceId'    => 'nullable|numeric',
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
            [
                'time2call.required' => 'لطفا مشخص کنید که در چه ساعتی با شما تماس بگیریم',
                'entity_type.string' => 'اطلاعات وارد شده صحیح نمی باشد',
                'entity_type.in'     => 'اطلاعات وارد شده صحیح نمی باشد',
                'entity_id.numeric'  => 'اطلاعات وارد شده صحیح نمی باشد',
                'entity_id.exists'   => 'اطلاعات وارد شده صحیح نمی باشد',
            ],
            $workflow->errorMessagesVariablesValidation('variable_values.', true)
        );
    }

    public function hasCustomError(): bool
    {
        /** @var Workflow $workflow */
        $workflow = request()->route('workflow');

        // if ($workflow->isTimeToCallOutOfRange($this->get('time2call'))) {
        //  $this->setError('متاسفانه در این بازه زمانی امکان پیگیری درخواست شما وجود ندارد.');
        //  return true;
        // }

        $entityType = $this->get('entity_type');
        if (!\in_array($entityType, $this->getValidEntityTypes(), true)) {
            $this->setError(self::INVALID_PRODUCT);

            return true;
        }

        $taskData             = new TaskDTO($this->get('full_name'), (string) $this->get('mobile'));
        $taskData->entityType = $entityType;
        $taskData->entityId   = $this->get('entity_id');
        $taskData->email      = $this->get('email');

        $duplicatedTask = resolve(TaskRepository::class)
            ->isThereATask($workflow, $taskData)
        ;
        if ($workflow->prevent_duplicates && null !== $duplicatedTask) {
            $applicant   = Auth::user();
            $description = sprintf(
                '%s در فرم %s مجددا برای این تسک با اطلاعات زیر درخواست داده است.',
                $applicant?->full_name ?? $taskData->fullName,
                $workflow->name_fa
            );
            event(new DuplicateTaskRequested($duplicatedTask, $taskData, $description));
            $this->setError('درخواست شما پیش از این ثبت شده است');

            return true;
        }

        return false;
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
