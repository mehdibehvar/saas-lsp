<?php

namespace App\Core\BPMS\Http\Controllers;

use App\Core\Access\Enums\RoleLevel;
use App\Core\BPMS\Entities\Task;
use App\Core\BPMS\Entities\Workflow;
use App\Core\BPMS\Enums\TaskDateRange;
use App\Core\BPMS\Enums\TaskPriority;
use App\Core\BPMS\Services\TaskSearch\CRMSearchParams;
use App\Core\BPMS\Services\TaskSearch\SearchService;
use App\Core\BPMS\Services\TaskSeparator\TaskSeparator;
use App\Core\BPMS\Validators\WorkflowScreenValidator;
use App\Core\General\Services\ResponseFactory\WebResponse;
use App\Core\User\Entities\User;
use App\Core\User\Facades\UserService;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;

class WorkflowScreenController
{
    public function toScreen(Request $request)
    {
        $type = $request->get('type');
        /*$user = UserService::user();
        if (
            !$user->hasPosition(['platform_owner', 'manager', 'crm_manager', 'marketing_manager']) &&
            $request->get('mode') != 'columnar'
        ) {
            return WebResponse::redirectWithParameter(
                'bpms.workflow.timeline',
                ['type' => $type, 'menu' => 'crm']
            );
        }*/

        $workflowId = $request->get('workflow_id');
        /** @var null|Workflow $workflow */
        $workflow = Workflow::query()
            ->when(
                $workflowId,
                function (Builder $query) use ($workflowId) {
                    $query->where('id', '=', $workflowId);
                },
                function (Builder $query) use ($type) {
                    $query->where('type', '=', $type)
                        ->orderByDesc('is_default');
                }
            )
            ->first();

        if (!$workflow) {
            return WebResponse::redirectFailed('bpms.workflow.list', "فرایندی از نوع $type یافت نشد!");
        }

        return WebResponse::redirectWithParameter(
            'bpms.workflow.screen',
            ['workflow' => $workflow->id, 'menu' => 'crm']
        );
    }

    public function screen(Workflow $workflow, Request $request, SearchService $searchService)
    {
        $validator = WorkflowScreenValidator::fromRequest($request->all());
        if ($validator->hasErrors()) {
            return WebResponse::redirectWithParameter('bpms.workflow.screen', ['workflow' => $workflow->id])
                ->withErrors($validator->errors());
        }

        $taskPriority = TaskPriority::cases();
        $allDateRanges = TaskDateRange::all();
        $params = (new CRMSearchParams(UserService::user()))
            ->setSearchKey($validator->get('s'))
            ->setShowAny($validator->get('showAny'))
            ->setEntityType($validator->get('entity_type'))
            ->setEntityId($validator->get('entity_id'))
            ->setDateRange($validator->get('date_range', collect(array_keys($allDateRanges))->first()))
            ->setFromDate($validator->get('from_date'))
            ->setToDate($validator->get('to_date'))
            ->setFailureReason($validator->get('failureReason'))
            ->setOwner($validator->get('owner'));

        $relatedWorkflows = Workflow::query()
            ->select('name_fa', 'id')
            ->withCount([
                'tasks' => fn($query) => $searchService->execute($query, $params)
                    ->whereNot('current_state_position', 'LIKE', '%final%')
            ])
            ->where('type', '=', $workflow->type)
            ->get();

        $workflow->load(['variables', 'states', 'failureReasons']);
        $tasks = $searchService->execute(Task::query(), $params)
            ->withCount(['followups'])
            ->with(['user', 'owner', 'entity', 'state'])
            ->orderByDesc('priority')
            ->orderBy('next_followup_date')
            ->limit(1500)
            ->get();
        $separatedTasks = (new TaskSeparator($workflow, $tasks))->separate();

        return WebResponse::view(
            'modules.bpms.screen.index',
            array_merge(
                compact('workflow', 'relatedWorkflows', 'allDateRanges', 'separatedTasks', 'taskPriority'),
                [
                    'totalTasks' => $tasks->count(),
                    'currentUser' => $params->currentUser(),
                    'dateRangeParam' => $params->dateRangeParam(),
                    'relatedEntity' => $params->relatedEntity(),
                    'userHaveMinAccessSupervisor' => has_min_access(RoleLevel::Supervisor, 'bpms'),
                    'owner' => $request->filled('owner') ? User::query()->find($request->get('owner')) : null,
                ]
            )
        );
    }
}
