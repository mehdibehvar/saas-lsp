<?php

declare(strict_types=1);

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

use App\Core\BPMS\DTOs\TaskDTO;
use App\Core\BPMS\Entities\Task;
use App\Core\BPMS\Entities\Workflow;
use App\Core\BPMS\Enums\TaskPriority;
use App\Core\BPMS\Events\ManuallyCreatedTask;
use App\Core\BPMS\Events\TaskUpdated;
use App\Core\BPMS\Services\TaskImporter\TaskImporter;
use App\Core\BPMS\Services\TaskImporter\TaskImporterDTO;
use App\Core\BPMS\Services\TaskManager\TaskManager;
use App\Core\BPMS\Utilities\TaskUtility;
use App\Core\BPMS\Validators\ImportBulkTasksValidator;
use App\Core\BPMS\Validators\TaskValidator;
use App\Core\General\Services\ResponseFactory\JsonResponse;
use App\Core\General\Services\ResponseFactory\WebResponse;
use App\Core\General\Utilities\StringUtility;
use App\Core\User\Entities\User;
use App\Core\User\Facades\UserService;
use App\Modules\HR\Shared\Entities\Position;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Spatie\SimpleExcel\SimpleExcelReader;

class TaskController
{
    public function updateTaskForm(Workflow $workflow, Request $request)
    {
        $currentUser  = UserService::user();
        $taskPriority = TaskPriority::cases();
        $user         = User::query()->find($request->get('user'));
        $html         = WebResponse::viewRender(
            'modules.bpms.components._task-form',
            compact('workflow', 'user', 'currentUser', 'taskPriority')
        );

        return JsonResponse::success('', compact('html'));
    }

    public function getAvailableOwners(Workflow $workflow, Request $request)
    {
        $searchKey         = $request->get('s');
        $allowedInitiators = $workflow->allowed_initiators;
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

    public function create(Workflow $workflow, Task $task, Request $request)
    {
        $validator = TaskValidator::validateOrFail($request->all());

        /** @var User $currentUser */
        $currentUser = UserService::user();

        $mobile = StringUtility::transformMobile((string) $validator->get('mobile'));
        $user   = TaskUtility::findUser(
            $mobile,
            $validator->get('email'),
            $validator->get('user'),
        );
        $taskData                 = new TaskDTO($validator->get('full_name'), $mobile);
        $taskData->email          = $validator->get('email');
        $taskData->userId         = $user?->id;
        $taskData->entityType     = $validator->get('entity_type');
        $taskData->entityId       = $validator->get('entity_id');
        $taskData->variableValues = $validator->get('variable_values');
        $taskData->description    = sprintf(
            'این تسک در تاریخ %s توسط %s بصورت دستی ایجاد شد.',
            nice_date(now()),
            $currentUser->full_name
        );
        $taskData->stateId          = $validator->get('state');
        $taskData->owner            = $validator->get('owner');
        $taskData->nextFollowupDate = Carbon::parse($validator->get('next_followup_date'));
        $taskData->priority         = TaskPriority::from($validator->get('priority'));
        $taskData->creatorId        = $currentUser->id;

        $task = resolve(TaskManager::class, ['task' => $task])
            ->prepare($workflow, $taskData)
        ;
        $task->save();
        event(new ManuallyCreatedTask(
            $task,
            $currentUser,
            $validator->get('description')
        ));

        return JsonResponse::success('تسک با موفقیت ذخیره شد.');
    }

    public function update(Workflow $workflow, Task $task, Request $request)
    {
        $beforeUpdate = clone $task;
        $validator    = TaskValidator::validateOrFail($request->all());
        $currentUser  = UserService::user();

        $mobile = StringUtility::transformMobile((string) $validator->get('mobile'));
        $user   = TaskUtility::findUser(
            $mobile,
            $validator->get('email'),
            $validator->get('user'),
        );
        $taskData                   = new TaskDTO($validator->get('full_name'), $mobile);
        $taskData->email            = $validator->get('email');
        $taskData->userId           = $user?->id;
        $taskData->entityType       = $validator->get('entity_type');
        $taskData->entityId         = $validator->get('entity_id');
        $taskData->variableValues   = $validator->get('variable_values');
        $taskData->stateId          = $validator->get('state');
        $taskData->owner            = $validator->get('owner');
        $taskData->nextFollowupDate = Carbon::parse($validator->get('next_followup_date'));
        $taskData->priority         = TaskPriority::from($validator->get('priority'));

        $task = resolve(TaskManager::class, [
            'task' => $task,
        ])
            ->prepare($workflow, $taskData)
        ;
        $task->save();
        event(new TaskUpdated($beforeUpdate, $task, $currentUser));

        return JsonResponse::success('تسک با موفقیت بروزرسانی شد.');
    }

    public function delete(Task $task)
    {
        $task->delete();

        return JsonResponse::success('تسک با موفقیت حذف شد.');
    }

    public function insert(Workflow $workflow, Request $request)
    {
        $validator = ImportBulkTasksValidator::validateOrFail($request->all());
        $user      = UserService::user();
        $rows      = SimpleExcelReader::create($validator->get('excel')->getRealPath(), 'xlsx')->getRows()->all();

        $taskImporterDto = (new TaskImporterDTO($rows))
            ->setDispatcherDuration($validator->get('dispatcher_duration'))
            ->setAvailableOwnerIds($validator->get('owners'))
            ->setEntityType($validator->get('entity_type'))
            ->setEntityId($validator->get('entity_id'))
        ;

        $importerState = (new TaskImporter($workflow, $taskImporterDto, $user))->handle();

        $messages = [
            "{$importerState->getDispatchedTasksCount()} تسک توزیع گردید.",
            "{$importerState->getStoredTasksCount()} تسک ذخیره شد.",
        ];

        if ($importerState->getDuplicatedTasksCount() > 0) {
            $messages[] = sprintf(
                '%s تسک تکراری بود. شناسه ها: %s',
                $importerState->getDuplicatedTasksCount(),
                $importerState->getImplodedDuplicatedTasksIds()
            );
        }
        if ($importerState->getInvalidTasksCount()) {
            $messages[] = sprintf(
                '%s تسک حاوی اطلاعات اشتباه بود. شناسه ها: %s',
                $importerState->getInvalidTasksCount(),
                $importerState->getImplodedFailedTasksIds()
            );
        }
        if ($importerState->getFailedTasksCount()) {
            $messages[] = sprintf(
                '%s تسک ذخیره نشد. شناسه ها: %s',
                $importerState->getFailedTasksCount(),
                $importerState->getImplodedFailedTasksIds()
            );
        }

        return JsonResponse::success(implode('<br />', $messages));
    }
}
