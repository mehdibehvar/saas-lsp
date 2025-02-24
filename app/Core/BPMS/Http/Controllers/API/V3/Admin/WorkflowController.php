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

namespace App\Core\BPMS\Http\Controllers\API\V3\Admin;

use App\Core\BPMS\Http\Requests\V3\Admin\WorkflowStoreRequest;
use App\Core\BPMS\Http\Requests\V3\Admin\WorkflowUpdateRequest;
use App\Core\BPMS\Http\Requests\ValidateCallConflictRequest;
use App\Core\BPMS\Http\Transformers\V3\Admin\WorkflowTransformer;
use App\Core\BPMS\Mappers\TaskMapper;
use App\Core\BPMS\Repositories\WorkflowRepository;
use App\Core\BPMS\Services\OwnerConflictResolution\Exceptions\AssignmentGuardException;
use App\Core\BPMS\Services\OwnerConflictResolution\TaskAssignmentGuard;
use App\Http\Controllers\BaseAdminAPIController;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Log;

class WorkflowController extends BaseAdminAPIController
{
    public function __construct()
    {
        parent::__construct(
            resolve(WorkflowRepository::class),
            resolve(WorkflowTransformer::class)
        );
    }

    /* // in base controller we have index method
       // If you want to overwrite index method un-comment it:
    public function index(Request $request): JsonResponse
    {
       // You can get response and work on it by un-comment:
       // $response = parent::index($request);
    }
    */

    /* // in base controller we have keyValList method
       // If you want to overwrite keyValList method un-comment it:
    public function keyValList(string $field, Request $request): JsonResponse
    {
       // You can get response and work on it by un-comment:
       // $response = parent::keyValList($field, $request);
    }
    */

    /* // in base controller we have show method
       // If you want to overwrite show method un-comment it:
    public function show(int $id, Request $request): JsonResponse
    {
       // You can get response and work on it by un-comment:
       // $response = parent::show($id, $request);
    }
    */

    public function store(WorkflowStoreRequest $request): JsonResponse
    {
        $model = $this->repository->create($request->validated());

        return $this->response->success($this->transformer->transformOne($model)->toArray());
    }

    public function update(int $id, WorkflowUpdateRequest $request): JsonResponse
    {
        $model = $this->repository->update($request->validated(), $id);

        return $this->response->success($this->transformer->transformOne($model)->toArray());
    }

    public function delete(int $id): JsonResponse
    {
        $this->repository->delete($id);

        return $this->response->success();
    }

    /* // in base controller we have signal method
       // If you want to overwrite signal method un-comment it:
    public function signal(int $id, string $type): JsonResponse
    {
       // You can get response and work on it by un-comment:
       // $response = parent::signal($id, $type);
    }
    */

    public function taskAssignmentGuard(
        int $workflowId,
        ValidateCallConflictRequest $request,
        TaskAssignmentGuard $taskAssignmentGuard,
    ): JsonResponse {
        $workflow = $this->repository->find($workflowId);
        $taskData = TaskMapper::requestMap($workflow, $request);

        try {
            $guardResponse = $taskAssignmentGuard->validate($taskData);
        } catch (AssignmentGuardException $exception) {
            Log::error($exception->getMessage(), compact('exception'));

            return $this->response->unprocessableEntity('مشکلی رخ داده است، لطفا مجددا تلاش کنید.');
        }

        if (!$guardResponse->isValid) {
            $customError = $guardResponse->message;
            return $this->response->pushExtraData(['data' => compact('customError')])
                ->unprocessableEntity('');
        }

        return $this->response->success();
    }
}
