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

namespace App\Core\BPMS\Services\TaskSearch;

use App\Core\Access\Enums\RoleLevel;
use App\Core\BPMS\Utilities\TaskScopeFilterUtility;
use Illuminate\Database\Eloquent\Builder;

class SearchService
{
    public function __construct(
        private readonly SearchFactory $factory
    ) {
    }

    public function execute(Builder $query, CRMSearchParams $params): Builder
    {
        if ($params->hasBeenSearched()) {
            $query = $this->handleSearch($query, $params);
        }

        $query = $this->handleDateRange($params, $query);
        $query = $this->handleAccessLevel($params, $query);
        $query = $this->handleRelatedEntity($params, $query);
        $query = $this->handleWorkflowType($params, $query);
        $query = $this->handleFailureReason($params, $query);
        $query = $this->handleTaskScope($params, $query);
        $query = $this->handleSuccessProbability($params, $query);
        $query = $this->handlePriority($params, $query);
        $query = $this->handleUserRequestCount($params, $query);

        return $this->handleOwner($params, $query);
    }

    private function handleSearch(Builder $query, CRMSearchParams $params): Builder
    {
        return $this->factory->createHandler(HandlerMap::Search)
            ->query($query, $params->searchKey)
        ;
    }

    private function handleDateRange(CRMSearchParams $params, Builder $query): Builder
    {
        if ($params->existsDataRange()) {
            $query = $this->factory->createHandler(HandlerMap::OnDateRange)
                ->query($query, $params->dateRange())
            ;
        }

        return $query;
    }

    private function handleAccessLevel(CRMSearchParams $params, Builder $query): Builder
    {
        if ($params->searchType->isGlobally()) {
            return $query;
        }

        if ($params->showAny && has_min_access(RoleLevel::Supervisor, 'bpms')) {
            return $query;
        }

        return $this->factory->createHandler(HandlerMap::OnlyCurrentOwnerTasks)
            ->query($query, $params->currentUser);
    }

    private function handleRelatedEntity(CRMSearchParams $params, Builder $query): Builder
    {
        $relatedEntity = $params->relatedEntity();
        if (null !== $relatedEntity) {
            $query = $this->factory->createHandler(HandlerMap::OnlyRelatedEntityTasks)
                ->query($query, $relatedEntity)
            ;
        }

        return $query;
    }

    private function handleWorkflowType(CRMSearchParams $params, Builder $query): Builder
    {
        if (null !== $params->type) {
            $query = $this->factory->createHandler(HandlerMap::OnlyWorkflowTypeTasks)
                ->query($query, $params->type)
            ;
        }

        return $query;
    }

    private function handleFailureReason(CRMSearchParams $params, Builder $query): Builder
    {
        if (null !== $params->failureReason) {
            $query = $this->factory->createHandler(HandlerMap::OnlyFailureReasonTasks)
                ->query($query, $params->failureReason)
            ;
        }

        return $query;
    }

    private function handleOwner(CRMSearchParams $params, Builder $query): Builder
    {
        if (null !== $params->owner
            && $params->showAny
            && has_min_access(RoleLevel::Supervisor, 'bpms')
        ) {
            $query = $this->factory->createHandler(HandlerMap::Owner)
                ->query($query, $params->owner)
            ;
        }

        return $query;
    }

    private function handleTaskScope(CRMSearchParams $params, Builder $query): Builder
    {
        if (null === $params->scope) {
            return $query;
        }

        TaskScopeFilterUtility::setCookie($params->scope);

        return $this->factory->createHandler(HandlerMap::ScopeFilter)
            ->query($query, $params->scope);
    }

    private function handleSuccessProbability(CRMSearchParams $params, Builder $query): Builder
    {
        if (null === $params->successProbability) {
            return $query;
        }

        return $this->factory->createHandler(HandlerMap::SuccessProbabilityFilter)
            ->query($query, $params->successProbability);
    }

    private function handlePriority(CRMSearchParams $params, Builder $query): Builder
    {
        if (null === $params->priority) {
            return $query;
        }

        return $this->factory->createHandler(HandlerMap::PriorityFilter)
            ->query($query, $params->priority);
    }

    private function handleUserRequestCount(CRMSearchParams $params, Builder $query): Builder
    {
        if (null === $params->userRequestCount) {
            return $query;
        }

        return $this->factory->createHandler(HandlerMap::UserRequestCountFilter)
            ->query($query, $params->userRequestCount);
    }
}
