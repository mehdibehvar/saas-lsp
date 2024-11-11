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

namespace App\Core\BPMS\Services\OwnerConflictResolution;

use App\Core\BPMS\DTOs\TaskDTO;
use App\Core\BPMS\Services\OwnerConflictResolution\Exceptions\AssignmentGuardException;
use App\Core\BPMS\Services\OwnerFinder\MainOwnerFinder;
use App\Core\BPMS\Services\OwnerFinder\OwnerFinderResponse;
use App\Core\BPMS\Utilities\DedicatedOwner;
use App\Core\BPMS\Utilities\UserIdentifier;
use App\Core\Platform\EntitiesMap\Entities\EntitiesMap;
use App\Core\User\Entities\User;
use App\Core\User\Repositories\UserRepository;
use App\Models\Contracts\BaseModelContract;
use Illuminate\Support\Facades\Auth;

class TaskAssignmentGuard
{
    public function __construct(
        private readonly MainOwnerFinder $ownerFinder,
        private readonly UserRepository $userRepository,
    ) {
    }

    /**
     * @throws AssignmentGuardException
     */
    public function validate(TaskDTO $taskData): TaskAssignmentResponse
    {
        $taskEntity = EntitiesMap::getEntity($taskData->entityType, $taskData->entityId);
        $dedicatedOwners = DedicatedOwner::find($taskData->workflow, $taskEntity);
        $selectedOwner = $this->getOwnerWithId($taskData->ownerId);
        if ($this->hasDedicatedOwnersConflict($dedicatedOwners, $taskData)) {
            return $this->mismatchedOwnerResponse($selectedOwner, $taskEntity);
        }

        if ($this->canSkipCallConflict($taskData)) {
            return new TaskAssignmentResponse(true);
        }

        $ownerFinderResponse = $this->getOwnerFinderResponse($taskData, $dedicatedOwners);
        if ($this->hasCallConflict($ownerFinderResponse, $selectedOwner->id)) {
            return $this->resolveCallConflict($ownerFinderResponse, $selectedOwner);
        }

        return new TaskAssignmentResponse(true);
    }

    private function hasCallConflict(
        ?OwnerFinderResponse $ownerFinderResponse,
        int $selectedOwnerId
    ): bool {
        return null !== $ownerFinderResponse && (
            $this->existsTopOwnerConflict($ownerFinderResponse, $selectedOwnerId)
                || $this->existsFirstOwnerConflict($ownerFinderResponse, $selectedOwnerId)
        );
    }

    /**
     * @throws AssignmentGuardException
     */
    private function resolveCallConflict(
        ?OwnerFinderResponse $ownerFinderResponse,
        User $selectedOwner
    ): TaskAssignmentResponse {
        if ($this->existsTopOwnerConflict($ownerFinderResponse, $selectedOwner->id)) {
            return $this->topOwnerConflict($ownerFinderResponse, $selectedOwner);
        }

        if ($this->existsFirstOwnerConflict($ownerFinderResponse, $selectedOwner->id)) {
            return $this->firstOwnerConflict($ownerFinderResponse, $selectedOwner);
        }

        return new TaskAssignmentResponse(true);
    }

    private function existsTopOwnerConflict(
        OwnerFinderResponse $ownerFinderResponse,
        int $selectedOwnerId
    ): bool {
        if ('topOwner' !== $ownerFinderResponse->ownerType) {
            return false;
        }

        return null             !== $ownerFinderResponse->ownerId
            && $selectedOwnerId !== $ownerFinderResponse->ownerId;
    }

    private function existsFirstOwnerConflict(
        OwnerFinderResponse $ownerFinderResponse,
        int $selectedOwnerId
    ): bool {
        if ('firstOwner' !== $ownerFinderResponse->ownerType) {
            return false;
        }

        return null             !== $ownerFinderResponse->ownerId
            && $selectedOwnerId !== $ownerFinderResponse->ownerId;
    }

    /**
     * @throws AssignmentGuardException
     */
    private function getOwnerWithId(int $ownerId): User
    {
        $owner = $this->userRepository
            ->newQuery()
            ->where('id', '=', $ownerId)
            ->first()
        ;

        if (null === $owner) {
            throw AssignmentGuardException::ownerNotFound($ownerId);
        }

        return $owner;
    }

    /**
     * @throws AssignmentGuardException
     */
    private function topOwnerConflict(
        ?OwnerFinderResponse $ownerFinderResponse,
        User $selectedOwner
    ): TaskAssignmentResponse {
        $topOwner = $this->getOwnerWithId($ownerFinderResponse->ownerId);

        return new TaskAssignmentResponse(
            false,
            trans('bpms::error-messages.owner_conflict', [
                'owner'         => $topOwner->full_name,
                'invalid_owner' => $selectedOwner->id === Auth::id() ? 'شما' : $selectedOwner->full_name,
            ])
        );
    }

    /**
     * @throws AssignmentGuardException
     */
    private function firstOwnerConflict(
        ?OwnerFinderResponse $ownerFinderResponse,
        User $selectedOwner
    ): TaskAssignmentResponse {
        $firstOwner = $this->getOwnerWithId($ownerFinderResponse->ownerId);

        return new TaskAssignmentResponse(
            false,
            trans('bpms::error-messages.owner_conflict', [
                'owner'         => $firstOwner->full_name,
                'invalid_owner' => $selectedOwner->id === Auth::id() ? 'شما' : $selectedOwner->full_name,
            ])
        );
    }

    private function activeFixCallConflict(TaskDTO $taskData): bool
    {
        return $taskData->workflow->fix_call_conflict;
    }

    private function canSkipCallConflict(TaskDTO $taskData): bool
    {
        return null === $taskData->ownerId
            || !$this->activeFixCallConflict($taskData)
            || $this->isPinned($taskData);
    }

    private function getOwnerFinderResponse(TaskDTO $taskData, array $dedicatedOwners): ?OwnerFinderResponse
    {
        return $this->ownerFinder->find(
            workflow: $taskData->workflow,
            userIdentifiers: UserIdentifier::fromTaskData($taskData),
            dedicatedOwnerIds: $dedicatedOwners,
        );
    }

    private function isPinned(TaskDTO $taskData): bool
    {
        return $taskData->pinned;
    }

    private function mismatchedOwnerResponse(
        User $selectedOwner,
        ?BaseModelContract $taskEntity
    ): TaskAssignmentResponse {
        return new TaskAssignmentResponse(
            false,
            trans('bpms::error-messages.mismatched_with_dedicated_owners', [
                'selected_owner' => $selectedOwner->full_name,
                'product' => $taskEntity->title_short ?? ($taskEntity->title ?? (
                    $taskEntity->name_fa ?? ($taskEntity->title_fa ?? 'نامشخص')
                )),
            ])
        );
    }

    private function hasDedicatedOwnersConflict(
        array $dedicatedOwners,
        TaskDTO $taskData
    ): bool {
        return ! empty($dedicatedOwners)
            && ! in_array($taskData->ownerId, $dedicatedOwners);
    }
}
