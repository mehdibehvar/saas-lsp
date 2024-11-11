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
use App\Core\BPMS\Entities\ManualBulkAction;
use App\Core\BPMS\Http\Transformers\ManualBulkActionTransformer;
use App\Core\BPMS\Repositories\ManualBulkActionLogRepository;
use App\Core\BPMS\Repositories\ManualBulkActionRepository;
use App\Core\General\Services\ResponseFactory\JsonResponse;
use App\Core\General\Services\ResponseFactory\WebResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class ManualBulkActionController
{
    public function __construct(
        private ManualBulkActionRepository $manualBulkActionRepository,
        private ManualBulkActionLogRepository $manualBulkActionLogRepository
    ) {
    }

    public function index(Workflow $workflow, Request $request)
    {
        $manualBulkActions = $this->manualBulkActionRepository
            ->with(['user'])
            ->where('workflow_id', $workflow->id)
            ->orderBy('id', 'desc')
            ->paginate()
        ;

        $manualBulkActions = ManualBulkActionTransformer::collection($request, $manualBulkActions);
        $states          = $workflow->states->sortBy('order');

        return WebResponse::view('modules.bpms.manual-bulk-action.index', [
            'workflow'          => $workflow,
            'states'            => $states,
            'manualBulkActions' => $manualBulkActions,
        ]);
    }

    public function download(ManualBulkAction $manualBulkAction)
    {
        $disableDownloadHour = config('workflow.workflow_export_disable_download_hour');
        if ($manualBulkAction->created_at->addHours($disableDownloadHour)->isPast()) {
            return JsonResponse::forbidden('زمان دانلود فایل به اتمام رسیده است.');
        }
        $this->manualBulkActionLogRepository->create([
            'user_id'               => Auth::id(),
            'manual_bulk_action_id' => $manualBulkAction->id,
        ]);

        return WebResponse::download(Storage::disk('public')->path($manualBulkAction->filePath));
    }
}
