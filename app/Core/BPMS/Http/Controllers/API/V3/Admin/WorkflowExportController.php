<?php

namespace App\Core\BPMS\Http\Controllers\API\V3\Admin;

use App\Core\BPMS\Criteria\WorkflowExportedTaskCriteria;
use App\Core\BPMS\DTOs\WorkflowExportDTO;
use App\Core\BPMS\Http\Requests\V3\Admin\WorkflowExportRequest;
use App\Core\BPMS\Jobs\WorkflowExportExcelJob;
use App\Core\BPMS\Repositories\TaskRepository;
use App\Core\BPMS\Repositories\WorkflowExportRepository;
use App\Http\Controllers\BaseAdminAPIController;
use App\Transformers\BaseTransformer;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Auth;

class WorkflowExportController extends BaseAdminAPIController
{
    public function __construct(
        WorkflowExportRepository $repository,
        BaseTransformer $transformer,
        private TaskRepository $taskRepository
    ) {
        parent::__construct($repository, $transformer);
    }

    public function count(WorkflowExportRequest $request): JsonResponse
    {
        $count = $this->taskRepository
            ->pushCriteria(resolve(WorkflowExportedTaskCriteria::class, ['dto' => WorkflowExportDTO::fromArray($request->validated())]))
            ->count();

        return $this->response->success(['count' => $count]);
    }

    public function store(WorkflowExportRequest $request): JsonResponse
    {
        $count = $this->taskRepository
            ->pushCriteria(resolve(WorkflowExportedTaskCriteria::class, ['dto' => WorkflowExportDTO::fromArray($request->validated())]))
            ->count();

        $workflowExport = $this->repository->create([
            'user_id' => Auth::id(),
            'workflow_id' => $request->workflow_id,
            'filters' => $request->validated(),
            'record_count' => $count
        ]);

        WorkflowExportExcelJob::dispatch($workflowExport);

        return $this->response->success(['count' => $count]);
    }
}
