<?php

namespace App\Core\BPMS\Http\Controllers\API;

use App\Core\BPMS\Entities\Task;
use App\Core\BPMS\Entities\Workflow;
use App\Core\BPMS\Enums\FollowupType;
use App\Core\BPMS\Http\Requests\LoadMoreTaskRequest;
use App\Core\BPMS\Mappers\SearchParamMapper;
use App\Core\BPMS\Services\TaskSearch\SearchService;
use App\Core\General\Services\ResponseFactory\JsonResponse;
use App\Core\General\Services\ResponseFactory\WebResponse;
use Illuminate\Support\Facades\Auth;

class WorkflowScreenController
{
    public function loadMoreTask(
        Workflow $workflow,
        LoadMoreTaskRequest $request,
        SearchService $searchService,
    ) {
        $user    = Auth::guard('sanctum')->user();
        $states  = $request->get('states');
        $isFinal = (bool) $request->get('is_final') ?? false;
        $params  = SearchParamMapper::requestMap($user, $request);
        $tasks   = $searchService->execute(Task::query(), $params)
            ->where('workflow_id', '=', $workflow->id)
            ->whereIn('state_id', json_decode($states))
            ->withCount(
                [
                    'followups' => fn($query) => $query->where('type', '=', FollowupType::Followup),
                    'followups as requests_count' => fn($query) => $query->where('type', '=', FollowupType::Request),
                ]
            )
            ->with(
                [
                    'user',
                    'user.media',
                    'owner',
                    'owner.media',
                    'entity',
                    'state',
                    'source',
                ]
            )
            ->orderByDesc('priority')
            ->orderBy(
                $isFinal ? 'last_followup_date' : 'next_followup_date',
                $isFinal ? 'desc' : 'asc'
            )
            ->paginate(config('workflow.screen.pagination.per_page'))
        ;

        return JsonResponse::success(
            '',
            [
                'html' => WebResponse::viewRender(
                    'modules.bpms.components._load-more',
                    compact('tasks')
                )
            ]
        );
    }
}
