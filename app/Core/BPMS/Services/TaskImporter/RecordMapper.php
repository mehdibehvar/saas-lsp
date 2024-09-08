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
use App\Core\BPMS\Enums\TaskPriority;
use App\Core\BPMS\Utilities\TaskUtility;
use App\Core\General\Utilities\OrNull;
use App\Core\Platform\EntitiesMap\Entities\EntitiesMap;
use App\Core\User\Entities\User;

class RecordMapper
{
    public function mapTaskData(
        TaskImporterDTO $importerDTO,
        array $record,
        User $currentUser,
    ): TaskDTO {
        $taskData = new TaskDTO(
            workflow: $importerDTO->workflow,
            fullName: $record['full_name'],
            mobile: $record['mobile'],
        );
        $this->setCreator($taskData, $record, $currentUser);
        $this->setUserId($record, $taskData);
        $this->setFromRecord($record, $taskData);
        $this->setSource($taskData);
        $this->setPayload($taskData, $record['payload'] ?? []);
        $this->setEntity($taskData, $importerDTO, $record);
        $this->setDescription($taskData, $record);
        $this->setPriority($taskData, $record);

        return $taskData;
    }

    private function findUser(array $record): ?User
    {
        return TaskUtility::findUser(
            $record['mobile'],
            $record['email'] ?? null,
            OrNull::intOrNull($record['user_id'])
        );
    }

    private function setFromRecord(TaskDTO $taskData, array $record): void
    {
        $taskData->email                     = $record['email']                       ?? null;
        $taskData->ownerId                   = $record['owner_id']                    ?? null;
        $taskData->stateId                   = $record['state_id']                    ?? null;
        $taskData->failureReasonId           = $record['failure_reason_id']           ?? null;
        $taskData->variableValues            = $record['variable_values']             ?? null;
        $taskData->paymentId                 = $record['cart_id']                     ?? null;
        $taskData->paidAt                    = $record['paid_at']                     ?? null;
        $taskData->income                    = $record['income']                      ?? null;
        $taskData->secondsToDone             = $record['seconds_to_done']             ?? null;
        $taskData->currentSuccessProbability = $record['current_success_probability'] ?? null;
        $taskData->lastFollowupDate          = $record['last_followup_date']          ?? null;
        $taskData->nextFollowupDate          = $record['next_followup_date']          ?? null;
        $taskData->finalizedAt               = $record['finalized_at']                ?? null;
        $taskData->createdAt                 = $record['created_at']                  ?? null;
        $taskData->updatedAt                 = $record['updated_at']                  ?? null;
    }

    private function setSource(TaskDTO $taskData): void
    {
        $taskData->sourceTitle = 'ورودی اکسل';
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
        $taskData->entityId   = $importerDTO->entityId   ?? ($record['entity_id'] ?? null);
    }

    private function setDescription(TaskDTO $taskData, array $record): void
    {
        if (!empty($record['description'])) {
            $taskData->description = $record['description'];

            return;
        }

        $relatedEntity         = EntitiesMap::getEntity($taskData->entityType, $taskData->entityId);
        $taskData->description = trans('bpms::import-tasks.default_description', [
            'product' => TaskUtility::getRelatedEntityTitle($relatedEntity),
            'date'    => nice_date(now()),
        ]);
    }

    private function setPriority(TaskDTO $taskData, array $record): void
    {
        $taskData->priority = !empty($record['priority'])
            ? TaskPriority::from($record['priority'])
            : TaskPriority::Medium;
    }

    private function setCreator(
        TaskDTO $taskData,
        array $record,
        User $currentUser
    ): void {
        $taskData->creator = self::getCreator($record, $currentUser);
    }

    private function getCreator(array $record, User $currentUser): User
    {
        if (empty($record['created_by'])) {
            return $currentUser;
        }

        $creator = User::query()->find($record['created_by']);
        if (null !== $creator) {
            return $creator;
        }

        return $currentUser;
    }

    private function setUserId(TaskDTO $taskData, array $record): void
    {
        $taskData->userId = self::findUser($record)?->id;
    }
}
