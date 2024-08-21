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
use App\Core\BPMS\Entities\Workflow;
use App\Core\BPMS\Enums\TaskPriority;
use App\Core\BPMS\Events\ManuallyCreatedTask;
use App\Core\BPMS\Events\TaskUpdated;
use App\Core\BPMS\Exceptions\DuplicateTaskException;
use App\Core\BPMS\Http\Requests\CreateTaskRequest;
use App\Core\BPMS\Http\Requests\UpdateTaskRequest;
use App\Core\BPMS\Http\Requests\ValidateCallConflictRequest;
use App\Core\BPMS\Mappers\TaskMapper;
use App\Core\BPMS\Services\CreateTask;
use App\Core\BPMS\Services\OwnerConflictResolution\TaskAssignmentGuard;
use App\Core\BPMS\Services\TaskImporter\TaskImporter;
use App\Core\BPMS\Services\TaskManager\TaskManager;
use App\Core\BPMS\Services\UpdateTask;
use App\Core\BPMS\Validators\ImportBulkTasksValidator;
use App\Core\General\Services\ResponseFactory\JsonResponse;
use App\Core\General\Services\ResponseFactory\WebResponse;
use App\Core\User\Entities\User;
use App\Modules\HR\Shared\Entities\Position;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Spatie\SimpleExcel\SimpleExcelReader;

class TaskController
{
    public function __construct(
        private readonly TaskManager $taskManager
    ) {
    }

    public function updateTaskForm(Workflow $workflow, Request $request)
    {
        $currentUser  = Auth::user();
        $taskPriority = TaskPriority::cases();
        $user         = User::query()->find($request->get('user'));
        $html         = WebResponse::viewRender(
            'modules.bpms.components._task-form',
            compact('workflow', 'user', 'currentUser', 'taskPriority')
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
        $allowedPositions  = Position::query()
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
        $description = trans('bpms::followup-messages.created_task_manually', [
            'date'    => nice_date(now()),
            'creator' => $currentUser->full_name,
        ]);
        $taskData = TaskMapper::requestMap($workflow, $request, $description, $currentUser);

        $guardResponse = $taskAssignmentGuard->validate($taskData);
        if (!$guardResponse->isValid) {
            return JsonResponse::unprocessableEntity($guardResponse->message);
        }

        try {
            $task = $createTask->execute($taskData);
        } catch (DuplicateTaskException $exception) {
            $duplicatedTask = $exception->duplicatedTask;
            $htmlMessage    = WebResponse::viewRender(
                'modules.bpms.components._task-error-message',
                compact('duplicatedTask')
            );

            return JsonResponse::unprocessableEntity($htmlMessage);
        }

        $followupDescription = html_anti_xss($request->get('description', ''));
        event(new ManuallyCreatedTask($task, $currentUser, $followupDescription));

        return JsonResponse::success(
            trans('bpms::success-messages.task_stored')
        );
    }

    public function update(
        Workflow $workflow,
        Task $task,
        UpdateTaskRequest $request,
        UpdateTask $updateTask,
        TaskAssignmentGuard $taskAssignmentGuard
    ) {
        $beforeUpdate = clone $task;
        $currentUser  = Auth::user();
        $taskData     = TaskMapper::requestMap(
            workflow: $workflow,
            request: $request,
            description: $request->get('description', $task->description),
            creator: $currentUser
        );
        $taskData->payload = $task->payload;

        $guardResponse = $taskAssignmentGuard->validate($taskData);
        if (!$guardResponse->isValid) {
            return JsonResponse::unprocessableEntity($guardResponse->message);
        }

        try {
            $task = $updateTask->execute($task, $taskData);
        } catch (DuplicateTaskException $exception) {
            $duplicatedTask = $exception->duplicatedTask;
            $htmlMessage    = WebResponse::viewRender(
                'modules.bpms.components._task-error-message',
                compact('duplicatedTask')
            );

            return JsonResponse::unprocessableEntity($htmlMessage);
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

    public function insert(Workflow $workflow, Request $request)
    {
        $validator = ImportBulkTasksValidator::validateOrFail($request->all());
        $user      = Auth::user();
        $rows      = SimpleExcelReader::create($validator->get('excel')->getRealPath(), 'xlsx')
            ->getRows()
            ->all()
        ;

        $taskImporterDto = $this->taskManager->buildTaskImporterDTO($validator, $rows);
        $importerService = resolve(TaskImporter::class, [
            'workflow'    => $workflow,
            'importerDTO' => $taskImporterDto,
            'currentUser' => $user,
        ]);
        $importerState = $importerService->handle();
        $messages      = $this->taskManager->generateImportMessages($importerState);

        return JsonResponse::success(implode('<br />', $messages));
    }

    public function validateCallConflict(
        Workflow $workflow,
        ValidateCallConflictRequest $request,
        TaskAssignmentGuard $taskAssignmentGuard,
    ) {
        $taskData      = TaskMapper::requestMap($workflow, $request);
        $guardResponse = $taskAssignmentGuard->validate($taskData);

        if (!$guardResponse->isValid) {
            return JsonResponse::unprocessableEntity($guardResponse->message);
        }

        return JsonResponse::success('');
    }
}
