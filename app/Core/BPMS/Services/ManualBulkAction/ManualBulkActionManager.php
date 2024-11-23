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

namespace App\Core\BPMS\Services\ManualBulkAction;

use App\Core\BPMS\Criteria\ManualBulkActionTaskCriteria;
use App\Core\BPMS\DTOs\ManualBulkActionDTO;
use App\Core\BPMS\Enums\ManualBulkAction as ManualBulkActionEnum;
use App\Core\BPMS\Jobs\BulkActionAsignTaskJob;
use App\Core\BPMS\Repositories\ManualBulkActionRepository;
use App\Core\BPMS\Repositories\TaskRepository;
use App\Core\BPMS\Services\ManualBulkAction\Strategies\AbstractManualBulkActionStrategies;
use App\Core\BPMS\Services\ManualBulkAction\Strategies\ChangeOwnerTask;
use App\Core\BPMS\Services\ManualBulkAction\Strategies\ChangeStateTask;
use App\Core\BPMS\Services\ManualBulkAction\Strategies\DeleteTask;
use App\Core\BPMS\Services\ManualBulkAction\Strategies\ExportExcel;
use App\Core\BPMS\Services\ManualBulkAction\Strategies\Validations\AbstractValidation;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class ManualBulkActionManager
{
    private ManualBulkActionEnum $action;
    private AbstractManualBulkActionStrategies $strategy;

    public function __construct(
        string $actionName,
        private TaskRepository $taskRepository,
        private ManualBulkActionRepository $repository
    ) {
        $this->action = ManualBulkActionEnum::fromName($actionName);
        $this->strategy = $this->strategy($this->action);
    }

    private function strategy(ManualBulkActionEnum $action): AbstractManualBulkActionStrategies
    {
        $class = match ($action) {
            ManualBulkActionEnum::ExportExcel => ExportExcel::class,
            ManualBulkActionEnum::DeleteTask => DeleteTask::class,
            ManualBulkActionEnum::ChangeStateTask => ChangeStateTask::class,
            ManualBulkActionEnum::ChangeOwnerTask => ChangeOwnerTask::class,
        };

        return new $class();
    }

    public function validate(): AbstractValidation
    {
        return $this->strategy->validation();
    }

    public function count(array $filters): int
    {
        $dto = $this->strategy->mapper()->getDTO($filters);

        return $this->taskRepository
            ->pushCriteria(resolve(ManualBulkActionTaskCriteria::class, compact('dto')))
            ->count();
    }

    public function action(array $filters): int
    {
        $dto = $this->strategy->mapper()->getDTO($filters);
        $records = $this->getRecords($dto);

        if ($records->count() === 0) {
            return 0;
        }

        DB::beginTransaction();
        try {
            $manualBulkAction = $this->repository->create([
                'action' => $this->action,
                'user_id' => Auth::id(),
                'workflow_id' => $filters['workflow_id'],
                'filters' => $filters,
                'record_count' => $records->count(),
            ]);

            BulkActionAsignTaskJob::dispatch($manualBulkAction->id, $records->pluck('id')->toArray());

            $this->strategy->action()->handle($manualBulkAction, $dto);

        } catch (\Exception $exception) {
            DB::rollBack();

            throw $exception;
        }

        DB::commit();

        return $manualBulkAction->record_count;
    }

    public function getRecords(ManualBulkActionDTO $dto): Collection
    {
        return $this->taskRepository
            ->pushCriteria(resolve(ManualBulkActionTaskCriteria::class, compact('dto')))
            ->get();
    }
}
