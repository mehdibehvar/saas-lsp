<?php

namespace App\Core\BPMS\TaskSearchService;

use App\Core\BPMS\TaskSearchService\Handlers\OnDateRange;
use App\Core\BPMS\TaskSearchService\Handlers\OnDateRangeForDelayed;
use App\Core\BPMS\TaskSearchService\Handlers\OnlyCurrentOwnerTasks;
use App\Core\BPMS\TaskSearchService\Handlers\OnlyFailureReasonTasks;
use App\Core\BPMS\TaskSearchService\Handlers\OnlyRelatedEntityTasks;
use App\Core\BPMS\TaskSearchService\Handlers\OnlyWorkflowTypeTasks;
use App\Core\BPMS\TaskSearchService\Handlers\OwnerTasks;
use App\Core\BPMS\TaskSearchService\Handlers\SearchText;

enum HandlerMap: string
{
    case Search = 'search';
    case OnDateRange = 'on_date_range';
    case OnDateRangeForDelayed = 'on_date_range_for_delayed';
    case OnlyCurrentOwnerTasks = 'only_current_owner_tasks';
    case OnlyRelatedEntityTasks = 'only_related_entity_tasks';
    case OnlyWorkflowTypeTasks = 'only_workflow_type_tasks';
    case OnlyFailureReasonTasks = 'only_failure_reason_tasks';
    case Owner = 'owner';

    public function getClass()
    {
        return match ($this) {
          self::Search => SearchText::class,
          self::OnDateRange => OnDateRange::class,
          self::OnDateRangeForDelayed => OnDateRangeForDelayed::class,
          self::OnlyCurrentOwnerTasks => OnlyCurrentOwnerTasks::class,
          self::OnlyRelatedEntityTasks => OnlyRelatedEntityTasks::class,
          self::OnlyWorkflowTypeTasks => OnlyWorkflowTypeTasks::class,
          self::OnlyFailureReasonTasks => OnlyFailureReasonTasks::class,
          self::Owner => OwnerTasks::class,
        };
    }
}
