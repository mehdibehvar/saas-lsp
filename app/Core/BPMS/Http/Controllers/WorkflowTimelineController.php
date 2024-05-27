<?php

namespace App\Core\BPMS\Http\Controllers;

use App\Core\BPMS\Entities\Task;
use App\Core\BPMS\Enums\StatePosition;
use App\Core\BPMS\Services\Timeline\TimelineService;
use App\Core\BPMS\Services\Timeline\TimelineStats;
use App\Core\General\Services\ResponseFactory\WebResponse;
use App\Core\User\Facades\UserService;
use Illuminate\Database\Eloquent\Builder;

class WorkflowTimelineController
{
    public function timeline(string $type, TimelineService $timelineService)
    {
        $currentUser = UserService::user();
        $timeline = $timelineService->prepareData($type, $currentUser->id);
        $timelineStats = (new TimelineStats($type, $currentUser))->prepareData();
        $dataRange = $timeline->currentLevel()->dateRange();
        $tasks = Task::query()
            ->withCount(['followups'])
            ->with(['user', 'owner', 'entity', 'state', 'workflow', 'workflow.primaryVariable'])
            ->where('owner_id', '=', $currentUser->id)
            ->whereHas('state', function (Builder $query) {
                $query->whereNotIn('position', StatePosition::finals());
            })
            ->whereHas('workflow', function (Builder $query) use ($type) {
                $query->where('type', '=', $type);
            })
            ->when(
                !is_null($dataRange),
                function (Builder $query) use ($dataRange) {
                    $query->onDateRange($dataRange);
                }
            )
            ->orderByDesc('priority')
            ->orderBy('next_followup_date')
            ->limit(config('workflow.timeline.tasks.limit'))
            ->get();


        return WebResponse::view(
            'modules.bpms.timeline.index',
            compact('type', 'currentUser', 'timeline', 'timelineStats', 'tasks')
        );
    }
}
