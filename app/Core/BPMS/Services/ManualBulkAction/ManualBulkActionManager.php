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

namespace App\Core\BPMS\Services\ManualBulkAction;

use App\Core\BPMS\Criteria\ManualBulkActionTaskCriteria;
use App\Core\BPMS\DTOs\ManualBulkActionDTO;
use App\Core\BPMS\Entities\ManualBulkAction;
use App\Core\BPMS\Exceptions\ManualBulkActionException;
use App\Core\BPMS\Repositories\ManualBulkActionRepository;
use App\Core\BPMS\Repositories\TaskRepository;
use App\Core\BPMS\Services\ManualBulkAction\Strategies\ManualBulkActionStrategiesInterface;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;

class ManualBulkActionManager
{
    private ManualBulkActionStrategiesInterface $strategy;

    private array $validatedData;

    public function __construct(
        private TaskRepository $taskRepository,
        private ManualBulkActionRepository $repository
    ) {
    }

    public function strategy(?string $name): self
    {
        if (!$name) {
            throw ManualBulkActionException::invalidStrategy();
        }

        $class = \App\Core\BPMS\Enums\ManualBulkAction::fromName($name)->getStrategy();

        if (!class_exists($class)) {
            throw ManualBulkActionException::invalidStrategy();
        }

        $this->strategy = new $class();

        return $this;
    }

    public function validate(Request $request): self
    {
        $validation = $this->strategy->validation();

        $validator = Validator::make(
            $validation->data($request),
            $validation->rules(),
            $validation->messages(),
            $validation->attributes()
        );

        if ($validator->fails()) {
            $errors = [];
            foreach ($validator->errors()->toArray() as $field => $messages) {
                foreach ($messages as $message) {
                    $errors[] = [
                        'field'   => $field,
                        'message' => trans($message),
                    ];
                }
            }

            throw ManualBulkActionException::invalidData($errors);
        }

        $this->validatedData = $validator->validated();

        return $this;
    }

    public function count(): int
    {
        return $this->taskRepository
            ->pushCriteria(resolve(
                ManualBulkActionTaskCriteria::class,
                [
                    'dto' => ManualBulkActionDTO::fromArray($this->validatedData),
                ]
            ))
            ->count()
        ;
    }

    public function action(Request $request): ManualBulkAction
    {
        $records = $this->getRecords();

        DB::beginTransaction();

        try {
            $manualBulkAction = $this->repository->create([
                'action'       => \App\Core\BPMS\Enums\ManualBulkAction::fromName($request->strategy),
                'user_id'      => Auth::id(),
                'workflow_id'  => $request->workflow_id,
                'filters'      => $this->validatedData,
                'record_count' => $records->count(),
            ]);

            $this->repository->sync($manualBulkAction->id, 'tasks', $records->pluck('id')->toArray());

            $action = $this->strategy->action();

            $action->handle($manualBulkAction);

            DB::commit();

            return $manualBulkAction;
        } catch (\Exception $exception) {
            DB::rollBack();

            throw $exception;
        }
    }

    public function getRecords(): Collection
    {
        return $this->taskRepository
            ->pushCriteria(resolve(
                ManualBulkActionTaskCriteria::class,
                [
                    'dto' => ManualBulkActionDTO::fromArray($this->validatedData),
                ]
            ))
            ->get(['id']);
    }
}
