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

namespace App\Core\BPMS\Services\OwnerFinder;

use App\Core\BPMS\DTOs\UserIdentifierDTO;
use App\Core\BPMS\Entities\Followup;
use App\Core\BPMS\Entities\Task;
use App\Core\BPMS\Entities\Workflow;
use App\Core\BPMS\Enums\FollowupType;
use App\Core\BPMS\Repositories\WorkflowRepository;
use App\Core\BPMS\Services\DistributionTask\OwnerSelector\OwnerRepository;
use App\Core\BPMS\Services\OwnerFinder\Exceptions\OwnerFinderException;
use App\Core\BPMS\Utilities\DedicatedOwner;
use App\Core\BPMS\Utilities\OwnerValidator;
use App\Core\BPMS\Utilities\UserIdentifier;
use App\Core\User\Entities\User;
use Illuminate\Database\Eloquent\Builder;

class MainOwnerFinder
{
    public function __construct(
        private readonly WorkflowRepository $workflowRepository,
        private readonly OwnerRepository $ownerRepository,
    ) {
    }

    /**
     * @param array<UserIdentifierDTO> $userIdentifiers
     */
    public function find(
        Workflow $workflow,
        array $userIdentifiers,
        array $dedicatedOwnerIds = []
    ): ?OwnerFinderResponse {
        $ownerId = $this->findTopOwnerIdForUser($userIdentifiers, $dedicatedOwnerIds);
        if (null !== $ownerId && OwnerValidator::isValid($workflow, $ownerId)) {
            return new OwnerFinderResponse('topOwner', $ownerId);
        }

        $ownerId = $this->findFirstOwnerIdForUser($userIdentifiers, $dedicatedOwnerIds);
        if (null !== $ownerId && OwnerValidator::isValid($workflow, $ownerId)) {
            return new OwnerFinderResponse('firstOwner', $ownerId);
        }

        return null;
    }

    /**
     * @throws OwnerFinderException
     */
    public function findOwner(Task $task): ?User
    {
        $userIdentifiers = UserIdentifier::fromTask($task);
        $dedicatedOwnerIds = DedicatedOwner::find($task->workflow, $task->entity);

        if (!$this->isIdentifiersValid($userIdentifiers) || !$this->isDedicatedOwnerIdsValid($dedicatedOwnerIds)) {
            throw OwnerFinderException::invalidData();
        }

        $ownerId = $this->find(
            workflow: $task->workflow,
            userIdentifiers: $userIdentifiers,
            dedicatedOwnerIds: $dedicatedOwnerIds
        )?->ownerId;
        if (null === $ownerId) {
            return null;
        }

        return $this->ownerRepository
            ->newQuery()
            ->where('id', '=', $ownerId)
            ->first()
        ;
    }

    /**
     * @param array<UserIdentifierDTO> $userIdentifiers
     */
    private function findTopOwnerIdForUser(array $userIdentifiers, array $dedicatedOwnerIds = []): ?int
    {
        return Followup::query()
            ->selectRaw('created_by, count(id) as followup_count')
            ->where(function (Builder $query) use ($dedicatedOwnerIds): void {
                $this->applyDedicatedOwnerCondition($query, $dedicatedOwnerIds, 'created_by');
            })
            ->whereIn('type', $this->getAllowedFollowupTypes())
            ->whereNotNull('created_by')
            ->whereHas(
                'task',
                fn (Builder $query) => $this->filterByUserIdentifiers($query, $userIdentifiers)
            )
            ->groupBy('created_by')
            ->orderByDesc('followup_count')
            ->first()
            ?->created_by
        ;
    }

    /**
     * @param array<UserIdentifierDTO> $userIdentifiers
     */
    private function findFirstOwnerIdForUser(array $userIdentifiers, array $dedicatedOwnerIds = []): ?int
    {
        return Task::query()
            ->where(function (Builder $query) use ($userIdentifiers): void {
                $this->filterByUserIdentifiers($query, $userIdentifiers);
            })
            ->where(function (Builder $query) use ($dedicatedOwnerIds): void {
                $this->applyDedicatedOwnerCondition($query, $dedicatedOwnerIds, 'owner_id');
            })
            ->whereNotIn('owner_id', $this->workflowRepository->allWorkflowManagerIds())
            ->whereNotNull('owner_id')
            ->orderByDesc('created_at')
            ->select(['owner_id'])
            ->first()
            ?->owner_id
        ;
    }

    private function isIdentifiersValid(array $userIdentifiers): bool
    {
        return \count($userIdentifiers) === \count(
            array_filter($userIdentifiers, static function ($element) {
                return $element instanceof UserIdentifierDTO;
            })
        );
    }

    private function isDedicatedOwnerIdsValid(array $dedicatedOwnerIds): bool
    {
        return \count($dedicatedOwnerIds) === \count(array_filter($dedicatedOwnerIds, 'is_numeric'));
    }

    private function getAllowedFollowupTypes(): array
    {
        return [
            FollowupType::Followup,
            FollowupType::Refer,
            FollowupType::Coupon,
            FollowupType::Notice,
        ];
    }

    private function filterByUserIdentifiers(Builder $query, array $userIdentifiers): void
    {
        foreach ($userIdentifiers as $counter => $userIdentifier) {
            $method = (0 === ((int) $counter)) ? 'where' : 'orWhere';
            $query->{$method}($userIdentifier->identifierType, '=', $userIdentifier->identifier);
        }
    }

    private function applyDedicatedOwnerCondition(
        Builder $query,
        array $dedicatedOwnerIds,
        string $column
    ): void {
        if (!empty($dedicatedOwnerIds)) {
            $query->whereIn($column, $dedicatedOwnerIds);
        }
    }
}
