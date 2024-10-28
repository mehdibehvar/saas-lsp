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

use App\Core\BPMS\Criteria\WaitingForDistribution;
use App\Core\BPMS\DTOs\DateRange;
use App\Core\BPMS\Entities\Workflow;
use App\Core\BPMS\Http\Requests\ManualDistributionRequest;
use App\Core\BPMS\Http\Resources\WaitingForDistributionTasks;
use App\Core\BPMS\Repositories\TaskRepository;
use App\Core\BPMS\Services\DistributionTask\ManualDispatcher\BulkDispatchDTO;
use App\Core\BPMS\Services\DistributionTask\ManualDispatcher\ManualDispatcher;
use App\Core\General\Services\ResponseFactory\JsonResponse;
use App\Core\General\Services\ResponseFactory\WebResponse;
use App\Core\User\Services\Auth\Contracts\AuthConfig;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ManualDistributionController
{
    public function manualDistributionScreen(
        Workflow $workflow,
        Request $request,
        TaskRepository $taskRepository
    ) {
        $tWaitingForDispatch = $taskRepository
            ->pushCriteria(new WaitingForDistribution($workflow->id))
            ->get()
        ;
        $tWaitingForDispatch = WaitingForDistributionTasks::collection($request, $tWaitingForDispatch);

        return WebResponse::view(
            'modules.bpms.manual-task-distribution.index',
            compact('tWaitingForDispatch', 'workflow')
        );
    }

    public function manualDistribution(
        Workflow $workflow,
        ManualDistributionRequest $request,
        ManualDispatcher $manualDispatcher,
    ) {
        $dateRange = new DateRange(
            now(),
            now()->addHours($request->get('dispatcher_duration'))
        );
        $response = $manualDispatcher->bulkDispatch(
            new BulkDispatchDTO(
                workflow : $workflow,
                taskIds  : explode(',', $request->get('task_ids')),
                owners   : (array) $request->get('owners'),
                dateRange: $dateRange,
                dispatcher: Auth::guard(AuthConfig::$authGuard)->user(),
                pinned: $request->filled('pinned')
            ),
        );

        $algorithmMessage = trans(
            'bpms::success-messages.manual_distribution_algorithm',
            [
                'task_count'  => $response->algorithmDistributedCount,
                'owner_count' => \count($response->algorithmOwners),
            ]
        );
        if ($response->callConflictDistributedCount > 0) {
            $callConflictMessage = trans(
                'bpms::success-messages.manual_distribution_call_conflict',
                [
                    'task_count'  => $response->callConflictDistributedCount,
                    'owner_count' => \count($response->callConflictOwners),
                ]
            );
        }
        session()->flash('message', $algorithmMessage . '<br />' . ($callConflictMessage ?? ''));

        return JsonResponse::success($algorithmMessage . '<br />' . ($callConflictMessage ?? ''));
    }
}
