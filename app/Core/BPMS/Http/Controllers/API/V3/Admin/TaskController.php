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

use App\Core\BPMS\Entities\Workflow;
use App\Core\BPMS\Http\Requests\V3\Admin\ImportTasksRequest;
use App\Core\BPMS\Http\Requests\V3\Admin\TaskStoreRequest;
use App\Core\BPMS\Http\Requests\V3\Admin\TaskUpdateRequest;
use App\Core\BPMS\Http\Transformers\V3\Admin\TaskTransformer;
use App\Core\BPMS\Mappers\ImporterMapper;
use App\Core\BPMS\Repositories\TaskRepository;
use App\Core\BPMS\Services\TaskImporter\TaskImporter;
use App\Http\Controllers\BaseAdminAPIController;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Auth;
use Spatie\SimpleExcel\SimpleExcelReader;

class TaskController extends BaseAdminAPIController
{
    public function __construct(
        TaskRepository $repository,
        TaskTransformer $transformer
    ) {
        parent::__construct($repository, $transformer);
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

    public function store(TaskStoreRequest $request): JsonResponse
    {
        $model = $this->repository->create($request->validated());

        return $this->response->success($this->transformer->transformOne($model)->toArray());
    }

    public function update(int $id, TaskUpdateRequest $request): JsonResponse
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

    public function import(Workflow $workflow, ImportTasksRequest $request): JsonResponse
    {
        $user = Auth::guard('sanctum')->user();
        $rows = SimpleExcelReader::create($request->file('excel')->getRealPath(), 'xlsx')
            ->getRows()
            ->all()
        ;

        $taskImporterDto = ImporterMapper::requestMap($request, $user, $workflow, $rows);

        /** @var TaskImporter $taskImporter */
        $taskImporter = resolve(TaskImporter::class, [
            'importerDTO' => $taskImporterDto,
        ]);
        $importerResponse = $taskImporter->handle();

        return $this->response->success(
            [],
            implode('<br />', $importerResponse->getMessages())
        );
    }
}
