<?php

namespace App\Core\BPMS\Http\Controllers;

use App\Core\BPMS\Entities\Followup;
use App\Core\BPMS\Entities\Task;
use App\Core\BPMS\Entities\Workflow;
use App\Core\BPMS\Enums\FollowupType;
use App\Core\BPMS\Http\Filters\TaskFilter;
use App\Core\General\Services\ResponseFactory\JsonResponse;
use App\Core\General\Services\ResponseFactory\WebResponse;
use App\Core\User\Entities\User;
use App\Core\User\Facades\UserService;
use App\Modules\SalesFlow\Cart\Entities\Coupon;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;

class WorkflowScreenController
{
    public function toScreen(Request $request)
    {
        $type = $request->get('type');
        $workflowId = $request->get('workflow_id');
        /* @var ?Workflow $workflow */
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

    public function screen(Workflow $workflow, Request $request)
    {
        /* @var User $currentUser */
        $currentUser = UserService::user();
        $searchKey = $request->get('s');
        $relatedTo = $request->get('related_to');
        $showAny = $request->get('showAny');
        $allDateRanges = $this->getDateRanges();
        $dateRange = $request->get(
            'date_range',
            collect(array_keys($allDateRanges))->first()
        );
        if ($request->filled(['s'])) {
            $showAny = 1;
        }

        $relatedWorkflow = Workflow::query()
            ->where('type', '=', $workflow->type)
            ->select('name_fa', 'id')
            ->pluck('name_fa', 'id')
            ->toArray();

        $workflow->load(['variables', 'states']);
        $tasks = (new TaskFilter())
            ->withCount(['followups'])
            ->with(['user', 'owner', 'entity'])
            ->onDateRange($dateRange, $searchKey)
            ->userTasks($currentUser, (bool)$showAny)
            ->relatedTo($relatedTo)
            ->search($searchKey)
            ->orderByDesc('priority')
            ->limit(1500)
            ->get();

        return WebResponse::view(
            'modules.bpms.workflow.screen',
            compact(
                'currentUser', 'workflow',
                'relatedWorkflow', 'tasks', 'allDateRanges',
                'dateRange'
            )
        );
    }

    public function getModal(Workflow $workflow, Task $task, Request $request)
    {
        $currentTab = $request->get('tab');
        $workflow->load('states');
        $task->load([
            'state', 'user',
            'user.enrollments' => function ($query) {
                $query->orderByDesc('created_at');
            }, 'user.enrollments.entity',
        ]);
        $nextTask = $workflow->tasks()
            ->where('id', '!=', $task->id)
            ->when($task->next_followup_date, function (Builder $query) use ($task) {
                $query->where('next_followup_date', '>', $task->next_followup_date);
            })
            ->orderBy('next_followup_date')
            ->first();

        $followups = Followup::query()
            ->with('task', 'task.entity', 'task.user', 'task.owner')
            ->whereHas('task', function (Builder $query) use ($task) {
                $query
                    ->when($task->user_id, function (Builder $query) use ($task) {
                        $query->where('user_id', '=', $task->user_id);
                    })
                    ->when($task->mobile, function (Builder $query) use ($task) {
                        $query->where('mobile', '=', $task->mobile);
                    })
                    ->when($task->email, function (Builder $query) use ($task) {
                        $query->where('email', '=', $task->email);
                    });
            })
            ->orderByDesc('created_at')
            ->get();

        $taskEnrollments = $task->user?->enrollments
            ->where('entity_type', '=', $task->entity_type)
            ->where('entity_id', '=', $task->entity_id);
        $taskFollowups = $followups->where('task_id', '=', $task->id)->toBase()->merge($taskEnrollments);

        $otherEnrollments = $task->user?->enrollments->whereNotIn('id', $taskEnrollments->pluck('id'));
        $otherFollowups = $followups->where('task_id', '!=', $task->id)->toBase()->merge($otherEnrollments);

        $notices = Followup::query()
            ->with('task', 'task.entity', 'task.user', 'task.owner')
            ->whereHas('task', function (Builder $query) use ($task) {
                $query
                    ->when($task->user_id, function (Builder $query) use ($task) {
                        $query->where('user_id', '=', $task->user_id);
                    })
                    ->when($task->mobile, function (Builder $query) use ($task) {
                        $query->where('mobile', '=', $task->mobile);
                    })
                    ->when($task->email, function (Builder $query) use ($task) {
                        $query->where('email', '=', $task->email);
                    });
            })
            ->where('type', '=', FollowupType::Notice->value)
            ->orderByDesc('created_at')
            ->get();

        $taskRelatedCoupons = Coupon::query()
            ->with('creator')
            ->where('source', '=', "task:$task->id")
            ->latest()
            ->get();

        $html = WebResponse::viewRender(
            'modules.bpms.workflow.followup-modal._index',
            compact('task', 'workflow', 'nextTask', 'taskFollowups', 'otherFollowups', 'taskRelatedCoupons', 'notices', 'currentTab')
        );

        return JsonResponse::success('', compact('html'));
    }

    /**
     * Provide dateRanges data
     * These values are used in the url
     * Like this: /core/bpms/workflow/1/screen?date_range=20230914000000-20231015235959
    */
    private function getDateRanges(): array
    {
        return [
            implode('-', [
                now()->subDays(30)->startOfDay()->format('YmdHis'),
                now()->endOfDay()->format('YmdHis')
            ]) => 'تسک‌های امروز',

            implode('-', [
                now()->subDays(30)->startOfDay()->format('YmdHis'),
                now()->addDay()->endOfDay()->format('YmdHis')
            ]) => 'تسک‌های فردا',

            implode('-', [
                now()->subDays(30)->startOfDay()->format('YmdHis'),
                verta()->endWeek()->toCarbon()->format('YmdHis')
            ]) => 'تسک‌های هفته کنونی',

            implode('-', [
                now()->addDay()->startOfDay()->format('YmdHis'),
                now()->addDays(7)->endOfDay()->format('YmdHis')
            ]) => 'تسک‌های هفت روز آینده',

            implode('-', [
                now()->addDay()->startOfDay()->format('YmdHis'),
                now()->addDays(30)->endOfDay()->format('YmdHis')
            ]) => 'تسک‌های سی روز آینده',

            implode('-', [
                now()->subYears(77)->startOfYear()->format('YmdHis'),
                now()->subDays(7)->startOfDay()->format('YmdHis'),
                'delayed'
            ]) => 'تسک‌های بیش از 7 روز عقب افتاده',

            implode('-', [
                now()->subYears(77)->startOfYear()->format('YmdHis'),
                now()->subDays(30)->startOfDay()->format('YmdHis'),
                'delayed'
            ]) => 'تسک‌های بیش از 30 روز عقب افتاده',
        ];
    }
}
