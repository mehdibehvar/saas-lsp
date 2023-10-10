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
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class WorkflowScreenController
{
    public function toScreen(Request $request)
    {
        $type       = $request->get('type');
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
        $searchKey   = $request->get('s');
        $filter      = $request->get('filter', 'today');
        $relatedTo   = $request->get('related_to');
        $showAny     = $request->get('showAny');
        $request->merge(['filter' => $filter]);

        # hotfix!
        if ($request->filled(['s'])) {
            $filter = '';
            $showAny = 1;
        } else if ($request->filter === 'custom_date') {
            if($request->filled(['from_date', 'to_date'])) {
                $filter = 'custom_date';
            } else {
                $filter = 'today';
            }
        }
        

        $relatedWorkflow = Workflow::query()
            ->where('type', '=', $workflow->type)
            ->select('name_fa', 'id')->pluck('name_fa', 'id')
            ->toArray();

        $filterMap = [
            'custom_date'        => [Carbon::parse($request->from_date)->startOfDay(), Carbon::parse($request->to_date)->endOfDay()],
            'nextSevenDays'      => [now()->addDay()->startOfDay(), now()->addDays(7)->endOfDay()],
            'nextThirtyDays'     => [now()->addDay()->startOfDay(), now()->addDays(30)->endOfDay()],
            'today'              => [now()->subDays(30)->startOfDay(), now()->endOfDay()],
            'tomorrow'           => [now()->subDays(30)->startOfDay(), now()->addDay()->endOfDay()],
            'current_week'       => [verta()->subDays(30)->startDay()->toCarbon(), verta()->endWeek()->toCarbon()],
            'delayed_to_a_week'  => now()->subDays(7)->startOfDay(),
            'delayed_to_a_month' => now()->subDays(30)->startOfDay(),
        ];

        //TODO refactor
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
                            $query->when(str_contains($filter, 'delayed'), function (Builder $query) use ($filterMap, $filter) {
                                $query
                                    ->whereHas('state', function (Builder $query) {
                                        $query->whereNotIn('position', [
                                            StatePosition::FinalFailed, StatePosition::FinalSuccess, StatePosition::FinalClosed,
                                        ]);
                                    })
                                    ->where(function (Builder $query) use ($filterMap, $filter) {
                                        $query
                                            ->where(function (Builder $query) use ($filterMap, $filter) {
                                                $query->whereNull('next_followup_date')
                                                    ->orWhereDate('next_followup_date', '<', $filterMap[$filter]);
                                            })
                                            ->whereDate('last_followup_date', '<', $filterMap[$filter]);
                                    });
                            }, function ($query) use ($filterMap, $filter) {
                                if (strlen($filter) == 0) {
                                    return $query;
                                }

                                return $query->whereBetween('next_followup_date', $filterMap[$filter]);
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
                },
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
                        ->when(str_contains($filter, 'delayed'), function ($query) use ($filterMap, $filter) {
                            $query
                                ->whereHas('state', function (Builder $query) {
                                    $query->whereNotIn('position', [
                                        StatePosition::FinalFailed, StatePosition::FinalSuccess, StatePosition::FinalClosed,
                                    ]);
                                })
                                ->where(function (Builder $query) use ($filterMap, $filter) {
                                    $query
                                        ->where(function (Builder $query) use ($filterMap, $filter) {
                                            $query->whereNull('next_followup_date')
                                                ->orWhereDate('next_followup_date', '<', $filterMap[$filter]);
                                        })
                                        ->whereDate('last_followup_date', '<', $filterMap[$filter]);
                                });
                        }, function ($query) use ($filterMap, $filter) {
                            if (strlen($filter) == 0) {
                                return $query;
                            }

                            return $query->whereBetween('next_followup_date', $filterMap[$filter]);
                        })
                        ->when($searchKey, function (Builder $query) use ($searchKey) {
                            $query->where(fn($query) => $query->where('user_id', '=', $searchKey)
                                    ->orWhere('email', 'LIKE', "%$searchKey%")
                                    ->orWhere('mobile', 'LIKE', "%$searchKey%")
                                    ->orWhere('full_name', 'LIKE', "%$searchKey%")
                                    ->orWhereHas('owner', function (Builder $query) use ($searchKey) {
                                        $query->where('display_name', 'LIKE', "%$searchKey%");
                                    }));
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
        $otherFollowups   = $followups->where('task_id', '!=', $task->id)->toBase()->merge($otherEnrollments);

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
