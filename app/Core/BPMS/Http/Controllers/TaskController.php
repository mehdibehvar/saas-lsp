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
use App\Core\BPMS\Events\CreatedTask;
use App\Core\BPMS\Events\TaskUpdated;
use App\Core\BPMS\Services\TaskImporter\TaskImporter;
use App\Core\BPMS\Services\TaskImporter\TaskImporterDTO;
use App\Core\BPMS\Utilities\TaskUtility;
use App\Core\BPMS\Validators\ImportBulkTasksValidator;
use App\Core\BPMS\Validators\TaskValidator;
use App\Core\General\Services\ResponseFactory\JsonResponse;
use App\Core\General\Services\ResponseFactory\WebResponse;
use App\Core\User\Entities\User;
use App\Core\User\Facades\UserService;
use App\Modules\HR\Shared\Entities\Position;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use League\Csv\Reader;

class TaskController
{
    public function updateTaskForm(Workflow $workflow, Request $request)
    {
        $currentUser = UserService::user();
        $taskPriority = TaskPriority::cases();
        $user = User::query()->find($request->get('user'));
        $html = WebResponse::viewRender(
            'modules.bpms.components._task-form',
            compact('workflow', 'user', 'currentUser', 'taskPriority')
        );

        return JsonResponse::success('', compact('html'));
    }

    public function getAvailableOwners(Workflow $workflow, Request $request)
    {
        $searchKey = $request->get('s');
        $allowedInitiators = $workflow->allowed_initiators;
        $allowedPositions = Position::query()
            ->whereIn('name_en', $allowedInitiators)
            ->pluck('id')
            ->toArray();

        $data = User::query()
            ->whereHas('employee', static function (Builder $query) use ($allowedPositions): void {
                $query->whereIn('position_id', $allowedPositions)
                    ->orWhere(static function (Builder $query) use ($allowedPositions): void {
                        foreach ($allowedPositions as $positionId) {
                            $query->orWhereJsonContains('other_positions', "{$positionId}");
                        }
                    });
            })
            ->search($searchKey)
            ->paginate($request->get('p', config('pagination.default_per_page')));

        return JsonResponse::success('', compact('data'));
    }

    public function createOrUpdate(Workflow $workflow, Task $task, Request $request)
    {
        $updating = $task->exists;
        $beforeUpdate = clone $task;
        $validator = TaskValidator::validateOrFail($request->all());
        $currentUser = UserService::user();

        $mobile = (string) $validator->get('mobile');
        $user = TaskUtility::findUser(
            $mobile,
            $validator->get('email'),
            $validator->get('user'),
        );
        $taskData = (new TaskDTO($validator->get('full_name'), $mobile))
            ->setEmail($validator->get('email'))
            ->setUserId($user?->id)
            ->setEntityType($validator->get('entity_type'))
            ->setEntityId($validator->get('entity_id'))
            ->setVariableValues($validator->get('variable_values'))
            ->setDescription($validator->get('description'))
            ->setState($validator->get('state'))
            ->setOwner($validator->get('owner'))
            ->setNextFollowupDate(Carbon::parse($validator->get('next_followup_date')))
            ->setPriority(TaskPriority::from($validator->get('priority')));

        if (! $updating) {
            $taskData->setCreatorId($currentUser->id);
        }
        $task->prepareTask($workflow, $taskData)->save();

        if ($updating) {
            event(new TaskUpdated($beforeUpdate, $task, $currentUser));

            return JsonResponse::success('تسک با موفقیت بروزرسانی شد.');
        }
        event(new CreatedTask($task, $currentUser));

        return JsonResponse::success('تسک با موفقیت ذخیره شد.');
    }

    public function delete(Task $task)
    {
        $task->delete();

        return JsonResponse::success('تسک با موفقیت حذف شد.');
    }

    /**
     * @throws \App\Core\General\Contracts\Exceptions\ValidateException
     * @throws \League\Csv\UnavailableStream|\League\Csv\Exception
     */
    public function insert(Workflow $workflow, Request $request)
    {
        $validator = ImportBulkTasksValidator::validateOrFail($request->all());
        $user = UserService::user();
        $csv = Reader::createFromPath($validator->get('excel')->getRealPath());
        $csv->setHeaderOffset(0);
        $dispatcherAt = $validator->get('dispatcher_at');
        $taskImporterDto = (new TaskImporterDTO($csv))
            ->setDispatcherAt(null !== $dispatcherAt ? Carbon::parse($dispatcherAt) : now())
            ->setAvailableOwnerIds($validator->get('owners'))
            ->setEntityType($validator->get('entity_type'))
            ->setEntityId($validator->get('entity_id'));
        $importerState = (new TaskImporter($workflow, $taskImporterDto, $user))->handle();

        $messages = [
            "{$importerState->getDispatchedTasksCount()} تسک توزیع گردید.",
            "{$importerState->getStoredTasksCount()} تسک ذخیره شد.",
            "{$importerState->getDuplicatedTasksCount()} تسک تکراری بود. شناسه ها: {$importerState->getImplodedDuplicatedTasksIds()}",
            "{$importerState->getInvalidTasksCount()} تسک حاوی اطلاعات اشتباه بود. شناسه ها: {$importerState->getImplodedFailedTasksIds()}",
            "{$importerState->getFailedTasksCount()} تسک ذخیره نشد. شناسه ها: {$importerState->getImplodedFailedTasksIds()}",
        ];

        return WebResponse::redirectSuccess($request->header('referer'))
                ->with('success', implode('<br />', $messages));
    }
}
