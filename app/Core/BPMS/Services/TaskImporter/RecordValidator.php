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

namespace App\Core\BPMS\Services\TaskImporter;

use App\Core\BPMS\Entities\FailureReason;
use App\Core\BPMS\Entities\Workflow;
use App\Core\BPMS\Entities\WorkflowState;
use App\Core\BPMS\Enums\StatePosition;
use App\Core\BPMS\Enums\SuccessProbability;
use App\Core\BPMS\Enums\TaskPriority;
use App\Core\BPMS\Services\TaskImporter\Exceptions\InvalidRecordException;
use App\Core\General\Contracts\EntityValidator;
use App\Core\User\Entities\User;
use App\Modules\HLMS\Entities\Course;
use App\Modules\LMS\Product\Entities\Product;
use App\Modules\SalesFlow\Cart\Entities\Cart;
use App\Modules\Shop\Entities\Product as ShopProduct;
use App\Modules\Survey\Entities\SurveyAnswersheet;
use Illuminate\Support\Facades\Log;

class RecordValidator extends EntityValidator
{
    /**
     * @throws InvalidRecordException
     */
    public static function validate(Workflow $workflow, array $record, int $key): array
    {
        $recordValidator = self::fromRequest($record);
        if (! self::isRecordInvalid($recordValidator, $workflow, $record)) {
            return $record;
        }

        if (! in_array('mobile', array_keys($recordValidator->errors()))) {
            // Remove invalid data from record.
            return array_diff_key(
                $record,
                array_flip(
                    array_keys($recordValidator->errors())
                )
            );
        }

        Log::error(
            trans('bpms::error-messages.invalid_record_excel', [
                'number' => $key,
            ]),
            [
                'your_information' => $record,
                'errors'           => $recordValidator->errors(),
            ]
        );

        throw InvalidRecordException::invalid($key, $recordValidator->errors());
    }

    public static function isRecordInvalid(
        self $recordValidator,
        Workflow $workflow,
        array $record,
    ): bool {
        if ($recordValidator->hasErrors()) {
            return true;
        }

        return !empty($record['workflow_id'])
            && $record['workflow_id'] !== $workflow->id;
    }

    public function rules(): array
    {
        $usersTable = (new User())->getTable();
        $workflowTable = (new Workflow())->getTable();
        $workflowStateTable = (new WorkflowState())->getTable();
        $failureReasonTable = (new FailureReason())->getTable();
        $productTable = (new Product())->getTable();
        $courseTable = (new Course())->getTable();
        $shopProductTable = (new ShopProduct())->getTable();
        $answersheetTable = (new SurveyAnswersheet())->getTable();
        $cartTable = (new Cart())->getTable();


        return [
            'created_by'                  => "nullable|numeric|exists:{$usersTable},id",
            'owner_id'                    => "nullable|numeric|exists:{$usersTable},id",
            'workflow_id'                 => "nullable|numeric|exists:{$workflowTable},id",
            'state_id'                    => "nullable|numeric|exists:{$workflowStateTable},id",
            'user_id'                     => "nullable|numeric|exists:{$usersTable},id",
            'failure_reason_id'           => "nullable|numeric|exists:{$failureReasonTable},id",
            'mobile'                      => 'required|mobile',
            'email'                       => 'nullable|string|email',
            'full_name'                   => 'nullable|string|max:128',
            'entity_type'                 => [
                'nullable',
                'string',
                "in:{$productTable},{$courseTable},{$shopProductTable},{$answersheetTable}",
            ],
            'entity_id'                   => 'nullable|numeric',
            'current_state_position'      => [
                'nullable',
                'in:' . implode(
                    ',',
                    array_column(StatePosition::cases(), 'value')
                )
            ],
            'description'                 => 'nullable|string',
            'priority'                    => [
                'nullable',
                'in:' . implode(
                    ',',
                    array_column(TaskPriority::cases(), 'value')
                )
            ],
            'variable_values'             => 'nullable|array',
            'payload'                     => 'nullable|array',
            'cart_id'                     => "nullable|numeric|exists:{$cartTable},id",
            'paid_at'                     => 'nullable|date',
            'income'                      => 'nullable|numeric',
            'seconds_to_done'             => 'nullable|numeric',
            'current_success_probability' => [
                'nullable',
                'in:' . implode(
                    ',',
                    array_column(SuccessProbability::cases(), 'value')
                )
            ],
            'last_followup_date'          => 'nullable|date',
            'next_followup_date'          => 'nullable|date',
            'next_followup_hour'          => 'nullable|numeric',
            'must_done_at'                => 'nullable|date',
            'finalized_at'                => 'nullable|date',
            'deleted_at'                  => 'nullable|date',
            'created_at'                  => 'nullable|date',
            'updated_at'                  => 'nullable|date',
        ];
    }
}
