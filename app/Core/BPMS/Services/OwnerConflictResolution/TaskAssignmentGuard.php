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

namespace App\Core\BPMS\Services\OwnerConflictResolution;

use App\Core\BPMS\DTOs\TaskDTO;
use App\Core\BPMS\Services\OwnerFinder\MainOwnerFinder;
use App\Core\BPMS\Services\OwnerFinder\OwnerFinderResponse;
use App\Core\BPMS\Utilities\UserIdentifier;
use App\Core\User\Entities\User;
use App\Core\User\Repositories\UserRepository;
use Illuminate\Support\Facades\Auth;

class TaskAssignmentGuard
{
    public function __construct(
        private readonly MainOwnerFinder $ownerFinder,
        private readonly UserRepository  $userRepository,
    ) {
    }

    public function validate(TaskDTO $taskData): TaskAssignmentResponse
    {
        if (null === $taskData->ownerId || !$this->activeFixCallConflict($taskData)) {
            return new TaskAssignmentResponse(true);
        }

        $selectedOwner   = $this->getOwner($taskData->ownerId);
        $userIdentifiers = UserIdentifier::fromTaskData($taskData);
        $ownerFinder     = $this->ownerFinder->find($userIdentifiers);

        if (null === $ownerFinder) {
            return new TaskAssignmentResponse(true);
        }

        if ($this->existsTopOwnerConflict($ownerFinder, $taskData)) {
            return $this->topOwnerConflict($ownerFinder, $selectedOwner);
        }

        if ($this->existsFirstOwnerConflict($ownerFinder, $taskData)) {
            return $this->firstOwnerConflict($ownerFinder, $selectedOwner);
        }

        return new TaskAssignmentResponse(true);
    }

    private function existsTopOwnerConflict(
        OwnerFinderResponse $ownerFinder,
        TaskDTO $taskData
    ): bool {
        if ('topOwner' !== $ownerFinder->ownerType) {
            return false;
        }

        return null               !== $ownerFinder->ownerId
            && $taskData->ownerId !== $ownerFinder->ownerId;
    }

    private function existsFirstOwnerConflict(
        OwnerFinderResponse $ownerFinder,
        TaskDTO $taskData
    ): bool {
        if ('firstOwner' !== $ownerFinder->ownerType) {
            return false;
        }

        return null               !== $ownerFinder->ownerId
            && $taskData->ownerId !== $ownerFinder->ownerId;
    }

    private function getOwner(int $ownerId): User
    {
        $owner = $this->userRepository
            ->newQuery()
            ->where('id', '=', $ownerId)
            ->first()
        ;

        if (null === $owner) {
            throw new \RuntimeException('Requested data is invalid!');
        }

        return $owner;
    }

    private function topOwnerConflict(
        ?OwnerFinderResponse $ownerFinder,
        User $selectedOwner
    ): TaskAssignmentResponse {
        $topOwner = $this->getOwner($ownerFinder->ownerId);

        return new TaskAssignmentResponse(
            false,
            trans('bpms::error-messages.owner_conflict', [
                'owner'      => $topOwner->full_name,
                'invalid_owner' => $selectedOwner->id === Auth::id() ? 'شما' : $selectedOwner->full_name,
            ])
        );
    }

    private function firstOwnerConflict(
        ?OwnerFinderResponse $ownerFinder,
        User $selectedOwner
    ): TaskAssignmentResponse {
        $firstOwner = $this->getOwner($ownerFinder->ownerId);

        return new TaskAssignmentResponse(
            false,
            trans('bpms::error-messages.owner_conflict', [
                'owner'      => $firstOwner->full_name,
                'invalid_owner' => $selectedOwner->id === Auth::id() ? 'شما' : $selectedOwner->full_name,
            ])
        );
    }

    private function activeFixCallConflict(TaskDTO $taskData): bool
    {
        return $taskData->workflow->fix_call_conflict;
    }
}
