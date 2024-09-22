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

use App\Core\BPMS\DTOs\TaskDTO;
use App\Core\User\Repositories\UserRepository;

class RecordMapper
{
    public function __construct(
        private readonly UserRepository $userRepository,
    ) {
    }

    public function mapTaskData(
        TaskImporterDTO $importerDTO,
        array $record,
    ): TaskDTO {
        $taskData = new TaskDTO(
            workflow: $importerDTO->workflow,
            mobile: $record['mobile'],
            fullName: $record['full_name'] ?? null,
        );
        $this->setFromRecord($taskData, $record);
        $taskData->sourceTitle = 'ورودی اکسل';
        $this->setPayload($taskData, $record['payload'] ?? []);
        $this->setEntity($taskData, $importerDTO, $record);

        return $taskData;
    }

    private function setFromRecord(TaskDTO $taskData, array $record): void
    {
        $taskData->email                     = $record['email']                                           ?? null;
        $taskData->ownerId                   = $record['owner_id']                                      ?? null;
        $taskData->stateId                   = $record['state_id']                                      ?? null;
        $taskData->failureReasonId           = $record['failure_reason_id']                     ?? null;
        $taskData->variableValues            = $record['variable_values']                        ?? null;
        $taskData->paymentId                 = $record['cart_id']                                     ?? null;
        $taskData->paidAt                    = $record['paid_at']                                        ?? null;
        $taskData->income                    = $record['income']                                         ?? null;
        $taskData->secondsToDone             = $record['seconds_to_done']                         ?? null;
        $taskData->currentSuccessProbability = $record['current_success_probability'] ?? null;
        $taskData->lastFollowupDate          = $record['last_followup_date']                   ?? null;
        $taskData->nextFollowupDate          = $record['next_followup_date']                   ?? null;
        $taskData->finalizedAt               = $record['finalized_at']                              ?? null;
        $taskData->createdAt                 = $record['created_at']                                  ?? null;
        $taskData->updatedAt                 = $record['updated_at']                                  ?? null;
    }

    private function setPayload(TaskDTO $taskData, array $payload): void
    {
        $taskData->payload
            ->setTimeToCall($payload['timeToCall'] ?? null)
            ->setOtherData($payload)
        ;
    }

    private function setEntity(
        TaskDTO $taskData,
        TaskImporterDTO $importerDTO,
        array $record
    ): void {
        $taskData->entityType = $importerDTO->entityType ?? ($record['entity_type'] ?? null);
        $taskData->entityId   = $importerDTO->entityId     ?? ($record['entity_id'] ?? null);
    }
}
