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

namespace App\Core\BPMS\Services\OwnerOrdination;

use App\Core\BPMS\Entities\Workflow;
use App\Core\BPMS\Entities\WorkflowDedicatedOwner;
use App\Core\BPMS\Entities\WorkflowOrdination;
use App\Core\BPMS\Enums\WorkflowOrdinationType;
use App\Core\BPMS\Events\DedicatedOwnerAssigned;
use App\Core\BPMS\Services\OwnerOrdination\DTOs\DedicatedOwnerDTO;
use App\Core\BPMS\Services\OwnerOrdination\DTOs\DedicatedOwnersEntityDTO;
use App\Core\BPMS\Services\OwnerOrdination\DTOs\OwnerOrdinationDTO;
use App\Core\BPMS\Services\OwnerOrdination\Exceptions\OwnerOrdinationException;
use App\Core\General\Utilities\OrNull;
use App\Core\Platform\EntitiesMap\Entities\EntitiesMap;
use App\Core\User\Entities\User;
use App\Models\Contracts\BaseModelContract;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class DedicatedOwnerOrdination
{
    public function assign(
        Workflow $workflow,
        User $actor,
        array $dedicatedOwners
    ): bool {
        DB::beginTransaction();

        try {
            $this->cleanAssignments($workflow);
            $ownerOrdinationData = $this->fetchOwnerOrdinationData($workflow, $actor, $dedicatedOwners);
            $this->insertDedicatedOwners($ownerOrdinationData->dedicatedOwners);
            $this->assignDedicatedOwners($ownerOrdinationData->ownerEntities);

            DB::commit();

            return true;
        } catch (\Throwable $exception) {
            DB::rollBack();
            Log::error($exception->getMessage(), compact('exception'));

            return false;
        }
    }

    private function cleanAssignments(
        Workflow $workflow
    ): void {
        WorkflowOrdination::query()
            ->where('ordination_type', '=', WorkflowOrdinationType::DedicatedOwnerCandidates)
            ->where('workflow_id', '=', $workflow->id)
            ->delete()
        ;
    }

    /**
     * @throws OwnerOrdinationException
     */
    private function fetchOwnerOrdinationData(
        Workflow $workflow,
        User $actor,
        array $dedicatedOwners,
    ): OwnerOrdinationDTO {
        $dedicatedOwnersData = [];
        $ownerEntities       = [];
        foreach ($dedicatedOwners as $data) {
            if ($this->isDataInvalid($data)) {
                continue;
            }
            $entity = $this->findRelatedEntity($data['entity']);
            if (null === $entity) {
                continue;
            }

            foreach ($data['owners'] as $owner) {
                $workflowOrdinationId  = $this->insertWorkflowOrdination($workflow->id, (int) $owner);
                $dedicatedOwnersData[] = new DedicatedOwnerDTO(
                    workflowOrdinationId: $workflowOrdinationId,
                    entityType: $entity->getMorphClass(),
                    entityId: $entity->id,
                );
            }

            $ownerEntities[] = new DedicatedOwnersEntityDTO(
                actor: $actor,
                workflowId: $workflow->id,
                ownerIds: $data['owners'],
                entity: $entity,
            );
        }

        return new OwnerOrdinationDTO($dedicatedOwnersData, $ownerEntities);
    }

    private function insertWorkflowOrdination(int $workflowId, int $ownerId): int
    {
        return WorkflowOrdination::query()
            ->insertGetId(
                [
                    'workflow_id'     => $workflowId,
                    'user_id'         => $ownerId,
                    'ordination_type' => WorkflowOrdinationType::DedicatedOwnerCandidates,
                ]
            )
        ;
    }

    /**
     * @throws OwnerOrdinationException
     */
    private function insertDedicatedOwners(array $dedicatedOwners): void
    {
        if (empty($dedicatedOwners)) {
            return;
        }

        OwnerOrdinationValidation::validateDedicatedOwners($dedicatedOwners);

        $dedicatedOwners = array_map(static fn ($dedicatedOwner) => $dedicatedOwner->toArray(), $dedicatedOwners);

        DB::table(WorkflowDedicatedOwner::TABLE)
            ->insert($dedicatedOwners)
        ;
    }

    /**
     * @throws OwnerOrdinationException
     */
    private function assignDedicatedOwners(array $ownerEntities): void
    {
        if (empty($ownerEntities)) {
            return;
        }

        OwnerOrdinationValidation::validateDedicatedOwnerEntities($ownerEntities);

        /** @var DedicatedOwnersEntityDTO $data */
        foreach ($ownerEntities as $data) {
            event(
                new DedicatedOwnerAssigned(
                    actor     : $data->actor,
                    workflowId: $data->workflowId,
                    entity    : $data->entity,
                    ownerIds  : $data->ownerIds
                )
            );
        }
    }

    private function isDataInvalid(mixed $data): bool
    {
        return empty($data['owners'])
            || empty($data['entity'])
            || !str_contains($data['entity'], ',');
    }

    private function findRelatedEntity($entity1): ?BaseModelContract
    {
        list($entityType, $entityId) = explode(',', $entity1);

        return EntitiesMap::getEntity($entityType, OrNull::intOrNull($entityId));
    }
}
