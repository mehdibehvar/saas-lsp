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

namespace App\Core\BPMS\Http\Controllers;

use App\Core\BPMS\Entities\Task;
use App\Core\BPMS\Enums\FollowupType;
use App\Core\BPMS\Enums\StatePosition;
use App\Core\BPMS\Services\Timeline\TimelineService;
use App\Core\BPMS\Services\Timeline\TimelineStats;
use App\Core\General\Services\ResponseFactory\WebResponse;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\Auth;

class WorkflowTimelineController
{
    public function timeline(string $type, TimelineService $timelineService)
    {
        $currentUser   = Auth::user();
        $timeline      = $timelineService->prepareData($type, $currentUser->id);
        $timelineStats = (new TimelineStats($type, $currentUser))->prepareData();
        $dataRange     = $timeline->currentLevel()->dateRange();
        $tasks         = Task::query()
            ->withCount(
                [
                    'followups' => fn($query) => $query->where('type', '=', FollowupType::Followup),
                    'followups as requests_count' => fn($query) => $query->where('type', '=', FollowupType::Request),
                ]
            )
            ->with(
                [
                    'user',
                    'owner',
                    'entity',
                    'state',
                    'workflow',
                    'workflow.primaryVariable',
                    'source',
                ]
            )
            ->where('owner_id', '=', $currentUser->id)
            ->whereHas('state', static function (Builder $query): void {
                $query->whereNotIn('position', StatePosition::finals());
            })
            ->whereHas('workflow', static function (Builder $query) use ($type): void {
                $query->where('type', '=', $type);
            })
            ->when(
                null !== $dataRange,
                static function (Builder $query) use ($dataRange): void {
                    $query->onDateRange($dataRange);
                }
            )
            ->orderByDesc('priority')
            ->orderBy('next_followup_date')
            ->limit(config('workflow.timeline.tasks.limit'))
            ->get()
        ;

        return WebResponse::view(
            'modules.bpms.timeline.index',
            compact('type', 'currentUser', 'timeline', 'timelineStats', 'tasks')
        );
    }
}
