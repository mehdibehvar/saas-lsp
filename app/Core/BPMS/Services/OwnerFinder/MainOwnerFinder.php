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
use App\Core\BPMS\Enums\FollowupType;
use App\Core\BPMS\Repositories\WorkflowRepository;
use App\Core\BPMS\Services\DistributionTask\OwnerSelector\OwnerRepository;
use App\Core\User\Entities\User;
use Illuminate\Database\Eloquent\Builder;

class MainOwnerFinder
{
    public function __construct(
        private readonly WorkflowRepository $workflowRepository,
        private readonly OwnerRepository    $ownerRepository,
    ) {
    }

    /**
     * @param array<UserIdentifierDTO> $userIdentifiers
     */
    public function find(array $userIdentifiers): ?OwnerFinderResponse
    {
        $ownerId = $this->findTopOwnerIdForUser($userIdentifiers);
        if (null !== $ownerId) {
            return new OwnerFinderResponse('topOwner', $ownerId);
        }

        $ownerId = $this->findFirstOwnerIdForUser($userIdentifiers);
        if (null !== $ownerId) {
            return new OwnerFinderResponse('firstOwner', $ownerId);
        }

        return null;
    }

    /**
     * @param array<UserIdentifierDTO> $userIdentifiers
     */
    public function findOwner(array $userIdentifiers): ?User
    {
        $ownerId = $this->find($userIdentifiers)?->ownerId;
        if (null === $ownerId) {
            return null;
        }

        return $this->ownerRepository
            ->newQuery()
            ->where('id', '=', $ownerId)
            ->first();
    }

    /**
     * @param array<UserIdentifierDTO> $userIdentifiers
     */
    private function findTopOwnerIdForUser(array $userIdentifiers): ?int
    {
        return Followup::query()
            ->selectRaw('created_by, count(id) as followup_count')
            ->whereIn('type', [FollowupType::Followup, FollowupType::Refer, FollowupType::Coupon, FollowupType::Notice])
            ->whereNotNull('created_by')
            ->whereHas('task', static function (Builder $query) use ($userIdentifiers): void {
                foreach ($userIdentifiers as $counter => $userIdentifier) {
                    $method = 0 === ((int) $counter) ? 'where' : 'orWhere';
                    $query->{$method}($userIdentifier->identifierType, '=', $userIdentifier->identifier);
                }
            })
            ->groupBy('created_by')
            ->orderByDesc('followup_count')
            ->first()
            ?->created_by
        ;
    }

    /**
     * @param array<UserIdentifierDTO> $userIdentifiers
     */
    private function findFirstOwnerIdForUser(array $userIdentifiers): ?int
    {
        return Task::query()
            ->where(static function (Builder $query) use ($userIdentifiers): void {
                foreach ($userIdentifiers as $counter => $userIdentifier) {
                    $method = 0 === ((int) $counter) ? 'where' : 'orWhere';
                    $query->{$method}($userIdentifier->identifierType, '=', $userIdentifier->identifier);
                }
            })
            ->whereNotIn('owner_id', $this->workflowRepository->allWorkflowManagerIds())
            ->whereNotNull('owner_id')
            ->orderByDesc('created_at')
            ->select(['owner_id'])
            ->first()
            ?->owner_id
        ;
    }
}
