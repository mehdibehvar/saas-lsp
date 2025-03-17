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

use App\Core\Access\Enums\RoleLevel;
use App\Core\BPMS\Criteria\RelatedTaskCriteria;
use App\Core\BPMS\Entities\Task;
use App\Core\BPMS\Enums\FollowupChannel;
use App\Core\BPMS\Enums\FollowupType;
use App\Core\BPMS\Enums\StatePosition;
use App\Core\BPMS\Enums\SuccessProbability;
use App\Core\BPMS\Enums\TaskPriority;
use App\Core\BPMS\Http\Resources\TaskFormTransformer;
use App\Core\BPMS\Repositories\TaskRepository;
use App\Core\BPMS\Services\FollowupManager\FollowupManager;
use App\Core\BPMS\Services\FollowupManager\FollowupManagerTransformer;
use App\Core\General\Services\ResponseFactory\JsonResponse;
use App\Core\General\Services\ResponseFactory\WebResponse;
use App\Core\Notify\Entities\PredefinedMessage;
use App\Core\Notify\Http\Transformers\V3\Admin\PredefinedMessageTransformer;
use App\Core\Notify\Utilities\NotificationVariables;
use App\Core\Term\Entities\Term;
use App\Core\Term\Enums\TermModule;
use App\Core\Term\Enums\TermType;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;

class TaskModalController
{
    public function __construct(
        private TaskRepository $taskRepository
    ) {
    }

    public function getModal(Task $task, Request $request)
    {
        $currentTab = $request->get('tab');
        $workflow   = $task->workflow;
        $workflow->load(['states', 'variables']);
        $taskPriority       = TaskPriority::cases();
        $successProbability = SuccessProbability::cases();
        $followupChannels   = FollowupChannel::cases();
        $task->load(['state', 'user', 'creator', 'owner']);

        $followupManager = FollowupManagerTransformer::make(
            $request,
            resolve(FollowupManager::class, [
                'task' => $task,
            ])
        );
        $nextTask = $workflow->tasks()
            ->where('id', '!=', $task->id)
            ->where('owner_id', '=', $task->owner_id)
            ->when(
                $task->next_followup_date,
                static function (Builder $query) use ($task): void {
                    $query->moreThanDate($task->next_followup_date);
                },
            )->when(
                !$task->next_followup_date && $task->last_followup_date,
                static function (Builder $query) use ($task): void {
                    $query->moreThanDate($task->last_followup_date);
                }
            )
            ->orderBy('next_followup_date')
            ->first()
        ;

        $userTasks = $this->taskRepository
            ->pushCriteria(new RelatedTaskCriteria($task->user_id, $task->mobile, $task->email))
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
                    'workflow',
                    'source',
                ]
            )
            ->has('workflow')
            ->whereNot('id', $task->id)
            ->orderBy('next_followup_date')
            ->orderBy('priority', 'desc')
            ->get()
        ;

        $finalStates = $workflow->states
            ->whereIn('position', StatePosition::finals())
            ->pluck('id')->toArray()
        ;
        $userFinalTasks = $userTasks->whereIn('state_id', $finalStates);
        $userOpenTasks  = $userTasks->whereNotIn('id', $userFinalTasks->pluck('id')->toArray());
        $taskInfo       = TaskFormTransformer::make($request, $task);

        $userHaveMinAccessSupervisor = has_min_access(RoleLevel::Supervisor, 'bpms');
        $customVariableKeys = array_keys(NotificationVariables::getAll());
        $predefinedMessages = PredefinedMessage::query()
            ->where('entity_type', '=', $workflow->getMorphClass())
            ->where('entity_id', '=', $workflow->getKey())
            ->get()
        ;
        $predefinedMessages = (new PredefinedMessageTransformer($request))
            ->transformMany($predefinedMessages)
            ->toArray()
        ;
        $actor = $request->user();
        $canEditTask = $actor->id === $task->getOwnerId()
            || $actor->id === $workflow->workflow_manager
            || has_min_access(RoleLevel::Manager, 'bpms', $actor);
        $termModel = new Term();
        $userTags = $task->user?->tags()->get(
            [
                $termModel->qualifyColumn('id'),
                $termModel->qualifyColumn('name_fa'),
                $termModel->qualifyColumn('slug'),
            ]
        ) ?? null;
        $html                        = WebResponse::viewRender(
            'modules.bpms.followup-modal._index',
            compact(
                'userHaveMinAccessSupervisor',
                'userOpenTasks',
                'userFinalTasks',
                'currentTab',
                'taskPriority',
                'task',
                'workflow',
                'successProbability',
                'followupChannels',
                'taskInfo',
                'followupManager',
                'nextTask',
                'customVariableKeys',
                'predefinedMessages',
                'canEditTask',
                'userTags',
            )
        );
        $mobile = $task->mobile;

        return JsonResponse::success(
            '',
            compact('html', 'mobile')
        );

    }
}
