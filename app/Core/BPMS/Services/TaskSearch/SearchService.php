<?php

namespace App\Core\BPMS\Services\TaskSearch;

use App\Core\Access\Enums\RoleLevel;
use Illuminate\Database\Eloquent\Builder;

class SearchService
{
    public function __construct(private readonly SearchFactory $factory)
    {
    }

    public function execute(Builder $query, CRMSearchParams $params): Builder
    {
        if ($params->hasBeenSearched()) {
            return $this->factory->createHandler(HandlerMap::Search)
                ->query($query, $params->searchKey());
        }

        if ($params->existsDataRange()) {
            $type = $params->isDelayed() ? HandlerMap::OnDateRangeForDelayed : HandlerMap::OnDateRange;
            $query = $this->factory->createHandler($type)
                ->query($query, $params->dateRange());
        }

        if (!$params->showAny() || !has_min_access(RoleLevel::Supervisor, 'bpms')) {
            $query = $this->factory->createHandler(HandlerMap::OnlyCurrentOwnerTasks)
                ->query($query, $params->currentUser());
        }

        $relatedEntity = $params->relatedEntity();
        if (!is_null($relatedEntity)) {
            $query = $this->factory->createHandler(HandlerMap::OnlyRelatedEntityTasks)
                ->query($query, $relatedEntity);
        }

        if (!is_null($params->type())) {
            $query = $this->factory->createHandler(HandlerMap::OnlyWorkflowTypeTasks)
                ->query($query, $params->currentUser());
        }

        if (!is_null($params->failureReason())) {
            $query = $this->factory->createHandler(HandlerMap::OnlyFailureReasonTasks)
                ->query($query, $params->failureReason());
        }

        if (!is_null($params->owner()) && $params->showAny() && has_min_access(RoleLevel::Supervisor, 'bpms')) {
            $query = $this->factory->createHandler(HandlerMap::Owner)
                ->query($query, $params->owner());
        }

        return $query;
    }
}
