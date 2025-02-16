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

use App\Core\BPMS\Entities\Source;
use App\Core\BPMS\Entities\Task;
use App\Core\BPMS\Entities\Workflow;
use App\Core\BPMS\Enums\TaskPriority;
use App\Core\BPMS\Events\TaskUpdated;
use App\Core\BPMS\Exceptions\DuplicateTaskException;
use App\Core\BPMS\Exceptions\InvalidOwnerException;
use App\Core\BPMS\Http\Requests\CreateTaskRequest;
use App\Core\BPMS\Http\Requests\UpdateTaskRequest;
use App\Core\BPMS\Mappers\TaskMapper;
use App\Core\BPMS\Services\CreateTask;
use App\Core\BPMS\Services\OwnerConflictResolution\Exceptions\AssignmentGuardException;
use App\Core\BPMS\Services\OwnerConflictResolution\TaskAssignmentGuard;
use App\Core\BPMS\Services\UpdateTask;
use App\Core\General\Services\ResponseFactory\JsonResponse;
use App\Core\General\Services\ResponseFactory\WebResponse;
use App\Core\User\Entities\User;
use App\Modules\HR\Shared\Entities\Position;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;

class TaskController
{
    public function updateTaskForm(Workflow $workflow, Request $request)
    {
        $currentUser  = Auth::user();
        $taskPriority = TaskPriority::cases();
        $sources = Source::query()->where('is_manually', '=', true)->get();
        $user         = User::query()->find($request->get('user'));
        $html         = WebResponse::viewRender(
            'modules.bpms.components._task-form',
            compact(
                'workflow',
                'user',
                'currentUser',
                'taskPriority',
                'sources'
            )
        );

        return JsonResponse::success(
            '',
            compact('html')
        );
    }

    public function getAvailableOwners(Workflow $workflow, Request $request)
    {
        $searchKey         = $request->get('s');
        $allowedInitiators = $workflow->allowedInitiators
            ->pluck('name_en')
            ->toArray()
        ;
        $allowedPositions = Position::query()
            ->whereIn('name_en', $allowedInitiators)
            ->pluck('id')
            ->toArray()
        ;

        $data = User::query()
            ->whereHas('employee', static function (Builder $query) use ($allowedPositions): void {
                $query->whereIn('position_id', $allowedPositions)
                    ->orWhere(static function (Builder $query) use ($allowedPositions): void {
                        foreach ($allowedPositions as $positionId) {
                            $query->orWhereJsonContains('other_positions', "{$positionId}");
                        }
                    })
                ;
            })
            ->search($searchKey)
            ->paginate($request->get('p', config('pagination.default_per_page')))
        ;

        return JsonResponse::success('', compact('data'));
    }

    public function create(
        Workflow $workflow,
        CreateTaskRequest $request,
        CreateTask $createTask,
        TaskAssignmentGuard $taskAssignmentGuard
    ) {
        /** @var User $currentUser */
        $currentUser = Auth::user();
        $taskData = TaskMapper::requestMap($workflow, $request, $currentUser);

        try {
            $guardResponse = $taskAssignmentGuard->validate($taskData);
        } catch (AssignmentGuardException $exception) {
            Log::error($exception->getMessage(), compact('exception'));

            return $this->response->unprocessableEntity('پیگیری کننده مورد نظر شما یافت نشد!');
        }
        if (!$guardResponse->isValid) {
            return JsonResponse::unprocessableEntity($guardResponse->message);
        }

        try {
            $task = $createTask->execute(
                $taskData,
                trans(
                    'bpms::followup-messages.created_task_manually',
                    [
                        'creator' => $currentUser->full_name,
                        'source' => $taskData->sourceTitle ?? ''
                    ]
                )
            );
        } catch (DuplicateTaskException $exception) {
            $duplicatedTask = $exception->duplicatedTask;
            $htmlMessage    = WebResponse::viewRender(
                'modules.bpms.components._task-error-message',
                compact('duplicatedTask')
            );

            return JsonResponse::unprocessableEntity(
                '',
                [
                    'customError' => $htmlMessage,
                ]
            );
        } catch (\Throwable $exception) {
            Log::error($exception->getMessage(), compact('exception'));

            return JsonResponse::error(
                'در فرآیند ذخیره سازی تسک مشکلی رخ داده است، لطفا مجددا تلاش کنید'
            );
        }

        return JsonResponse::success(
            trans('bpms::success-messages.task_stored')
        );
    }

    public function update(
        Workflow $workflow,
        Task $task,
        UpdateTaskRequest $request,
        UpdateTask $updateTask,
    ) {
        $beforeUpdate = clone $task;
        $currentUser  = Auth::user();
        $taskData     = TaskMapper::requestMap(
            workflow: $workflow,
            request: $request,
            creator: $currentUser
        );
        $taskData->payload = $task->payload;

        try {
            $task = $updateTask->execute($task, $taskData);
        } catch (DuplicateTaskException $exception) {
            $duplicatedTask = $exception->duplicatedTask;
            $htmlMessage    = WebResponse::viewRender(
                'modules.bpms.components._task-error-message',
                compact('duplicatedTask')
            );

            return JsonResponse::unprocessableEntity($htmlMessage);
        } catch (InvalidOwnerException $exception) {
            return JsonResponse::unprocessableEntity($exception->getMessage());
        }

        event(new TaskUpdated($beforeUpdate, $task, $currentUser));

        return JsonResponse::success(
            trans('bpms::success-messages.task_stored')
        );
    }

    public function delete(Task $task)
    {
        $task->delete();

        return JsonResponse::success(
            trans('bpms::success-messages.task_deleted')
        );
    }
}
