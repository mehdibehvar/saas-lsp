<?php

namespace App\Core\BPMS\Http\Controllers;

use App\Core\Access\Enums\RoleLevel;
use App\Core\BPMS\Entities\Followup;
use App\Core\BPMS\Entities\Task;
use App\Core\BPMS\Entities\Workflow;
use App\Core\BPMS\Enums\FollowupType;
use App\Core\BPMS\Enums\StatePosition;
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
        /* @var ?Workflow $workflow */
        $workflow = Workflow::query()
            ->where('type', '=', $type)
            ->latest()->first();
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
        $filter = $request->get('filter');
        $relatedTo = $request->get('related_to');

        $relatedWorkflow = Workflow::query()
            ->where('type', '=', $workflow->type)
            ->select('name_fa', 'id')->pluck('name_fa', 'id')
            ->toArray();

        $filterMap = [
            'today' => [now()->startOfDay(), now()->endOfDay()],
            'yesterday' => [now()->subDay()->startOfDay(), now()->subDay()->endOfDay()],
            'tomorrow' => [now()->addDay()->startOfDay(), now()->addDay()->endOfDay()],
            'current_week' => [verta()->startWeek()->toCarbon(), verta()->endWeek()->toCarbon()],
            'previous_week' => [verta()->subWeek()->startWeek()->toCarbon(), verta()->subWeek()->endWeek()->toCarbon()],
            'next_week' => [verta()->addWeek()->startWeek()->toCarbon(), verta()->addWeek()->endWeek()->toCarbon()],
            'previous_month' => [verta()->subMonth()->startMonth()->toCarbon(), verta()->subMonth()->endMonth()->toCarbon()],
            'next_month' => [verta()->addMonth()->startMonth()->toCarbon(), verta()->addMonth()->endMonth()->toCarbon()],
            'delayed_to_a_week' => [now()->subDays(7)->startOfDay(), now()->endOfDay()],
            'delayed_to_a_month' => [now()->subDays(30)->startOfDay(), now()->endOfDay()],
            'delayed_for_more_than_a_month' => [now()->subYears(10)->startOfYear(), now()->subDays(30)->startOfDay()],
        ];
        $showAny = $request->get('showAny');
        $workflow
            ->loadCount([
                'tasks' => function ($query) use ($searchKey, $filterMap, $filter, $showAny, $currentUser, $relatedTo) {
                    $query
                        ->when(!$searchKey && (!$showAny || !has_min_access(RoleLevel::Supervisor, 'bpms', $currentUser)), function (Builder $query) use ($currentUser) {
                            $query->where('owner_id', '=', $currentUser->id);
                        })
                        ->when(!$searchKey && $relatedTo, function (Builder $query) use ($relatedTo) {
                            $data = explode(',', $relatedTo);
                            $query->where('entity_type', '=', $data[0])
                                ->where('entity_id', '=', $data[1]);
                        })
                        ->when(!$searchKey, function (Builder $query) use ($filterMap, $filter) {
                            $query->whereBetween('next_followup_date', $filterMap[$filter] ?? $filterMap['today']);
                        })
                        ->when(!$searchKey && str_contains($filter, 'delayed'), function (Builder $query) use ($filterMap, $filter) {
                            $query
                                ->whereHas('state', function (Builder $query) {
                                    $query->whereNotIn('position', [
                                        StatePosition::FinalFailed, StatePosition::FinalSuccess, StatePosition::FinalClosed
                                    ]);
                                })
                                ->where(function (Builder $query) use ($filterMap, $filter) {
                                    $query->whereNull('next_followup_date')
                                        ->orWhereBetween('last_followup_date', $filterMap[$filter] ?? $filterMap['today']);
                                });
                        })
                        ->when($searchKey, function (Builder $query) use ($searchKey) {
                            $query->where('user_id', '=', $searchKey)
                                ->orWhere('email', 'LIKE', "%$searchKey%")
                                ->orWhere('mobile', 'LIKE', "%$searchKey%")
                                ->orWhere('full_name', 'LIKE', "%$searchKey%")
                                ->orWhereHas('owner', function (Builder $query) use ($searchKey) {
                                    $query->where('display_name', 'LIKE', "%$searchKey%");
                                });
                        });
                }
            ])
            ->load([
                'variables', 'states', 'states.tasks.user',
                'states.tasks.entity', 'states.tasks.owner',
                'states.tasks' => function ($query) use ($searchKey, $filterMap, $filter, $showAny, $currentUser, $relatedTo) {
                    $query
                        ->withCount('followups')
                        ->when(!$showAny || !has_min_access(RoleLevel::Supervisor, 'bpms', $currentUser), function (Builder $query) use ($currentUser) {
                            $query->where('owner_id', '=', $currentUser->id);
                        })
                        ->when($relatedTo, function (Builder $query) use ($relatedTo) {
                            $data = explode(',', $relatedTo);
                            $query->where('entity_type', '=', $data[0])
                                ->where('entity_id', '=', $data[1]);
                        })
                        ->whereBetween('next_followup_date', $filterMap[$filter] ?? $filterMap['today'])
                        ->when(str_contains($filter, 'delayed'), function (Builder $query) use ($filterMap, $filter) {
                            $query
                                ->whereHas('state', function (Builder $query) {
                                    $query->whereNotIn('position', [
                                        StatePosition::FinalFailed, StatePosition::FinalSuccess, StatePosition::FinalClosed
                                    ]);
                                })
                                ->where(function (Builder $query) use ($filterMap, $filter) {
                                    $query->whereNull('next_followup_date')
                                        ->orWhereBetween('last_followup_date', $filterMap[$filter] ?? $filterMap['today']);
                                });
                        })
                        ->when($searchKey, function (Builder $query) use ($searchKey) {
                            $query
                                ->where('user_id', '=', $searchKey)
                                ->orWhere('email', 'LIKE', "%$searchKey%")
                                ->orWhere('mobile', 'LIKE', "%$searchKey%")
                                ->orWhere('full_name', 'LIKE', "%$searchKey%")
                                ->orWhereHas('owner', function (Builder $query) use ($searchKey) {
                                    $query->where('display_name', 'LIKE', "%$searchKey%");
                                });
                        })
                        ->orderByDesc('priority')
                        ->limit(1500);
                },
            ]);

        return WebResponse::view(
            'modules.bpms.workflow.screen',
            compact('currentUser', 'workflow', 'relatedWorkflow')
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
            }, 'user.enrollments.entity'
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
}
