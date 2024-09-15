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

use App\Core\BPMS\Entities\Workflow;
use App\Core\BPMS\Entities\WorkflowExport;
use App\Core\BPMS\Http\Transformers\WorkflowExportTransformer;
use App\Core\BPMS\Repositories\WorkflowExportLogRepository;
use App\Core\BPMS\Repositories\WorkflowExportRepository;
use App\Core\General\Services\ResponseFactory\JsonResponse;
use App\Core\General\Services\ResponseFactory\WebResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class WorkflowExportController
{
    public function __construct(
        private WorkflowExportRepository $workflowExportRepository,
        private WorkflowExportLogRepository $workflowExportLogRepository
    ) {
    }

    public function index(Workflow $workflow, Request $request)
    {
        $workflowExports = $this->workflowExportRepository
            ->with(['user'])
            ->where('workflow_id', $workflow->id)
            ->orderBy('id', 'desc')
            ->paginate()
        ;

        $workflowExports = WorkflowExportTransformer::collection($request, $workflowExports);
        $states          = $workflow->states->sortBy('order');

        return WebResponse::view('modules.bpms.workflow-export.index', [
            'workflow'        => $workflow,
            'states'          => $states,
            'workflowExports' => $workflowExports,
        ]);
    }

    public function download(WorkflowExport $workflowExport)
    {
        $disableDownloadHour = config('workflow.workflow_export_disable_download_hour');
        if ($workflowExport->created_at->addHours($disableDownloadHour)->isPast()) {
            return JsonResponse::forbidden('زمان دانلود فایل به اتمام رسیده است.');
        }
        $this->workflowExportLogRepository->create([
            'user_id'            => Auth::id(),
            'workflow_export_id' => $workflowExport->id,
        ]);

        return WebResponse::download(Storage::disk('public')->path($workflowExport->filePath));
    }
}
