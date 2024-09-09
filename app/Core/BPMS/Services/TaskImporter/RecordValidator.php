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

use App\Core\BPMS\Entities\Workflow;
use App\Core\BPMS\Enums\StatePosition;
use App\Core\BPMS\Enums\SuccessProbability;
use App\Core\BPMS\Enums\TaskPriority;
use App\Core\BPMS\Services\TaskImporter\Exceptions\InvalidRecordException;
use App\Core\General\Contracts\EntityValidator;
use Illuminate\Support\Facades\Log;

class RecordValidator extends EntityValidator
{
    public static function validate(Workflow $workflow, array $record, int $key): void
    {
        $recordValidator = self::fromRequest($record);
        if (!self::isRecordInvalid($recordValidator, $workflow, $record)) {
            return;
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

        throw InvalidRecordException::invalid($key);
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
        return [
            'created_by'                  => 'nullable|numeric|exists:users,id',
            'owner_id'                    => 'nullable|numeric|exists:users,id',
            'workflow_id'                 => 'nullable|numeric|exists:bpms_workflows,id',
            'state_id'                    => 'nullable|numeric|exists:bpms_workflow_states,id',
            'user_id'                     => 'nullable|numeric|exists:users,id',
            'failure_reason_id'           => 'nullable|numeric|exists:bpms_workflow_failure_reasons,id',
            'mobile'                      => 'required|mobile',
            'email'                       => 'nullable|string|email',
            'full_name'                   => 'nullable|string|max:128',
            'entity_type'                 => 'nullable|string|in:lms_products,hlms_courses,shop_products,survey_answersheets',
            'entity_id'                   => 'nullable|numeric',
            'current_state_position'      => 'nullable|in:' . implode(',', array_column(StatePosition::cases(), 'value')),
            'description'                 => 'nullable|string',
            'priority'                    => 'nullable|in:' . implode(',', array_column(TaskPriority::cases(), 'value')),
            'variable_values'             => 'nullable|array',
            'payload'                     => 'nullable|array',
            'cart_id'                     => 'nullable|numeric|exists:salesflow_carts,id',
            'paid_at'                     => 'nullable|date',
            'income'                      => 'nullable|numeric',
            'seconds_to_done'             => 'nullable|numeric',
            'current_success_probability' => 'nullable|in:' . implode(',', array_column(SuccessProbability::cases(), 'value')),
            'last_followup_date'          => 'nullable|date',
            'next_followup_date'          => 'nullable|date',
            'must_done_at'                => 'nullable|date',
            'finalized_at'                => 'nullable|date',
            'deleted_at'                  => 'nullable|date',
            'created_at'                  => 'nullable|date',
            'updated_at'                  => 'nullable|date',
        ];
    }
}
