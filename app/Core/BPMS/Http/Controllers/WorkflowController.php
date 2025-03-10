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
use App\Core\BPMS\Http\Filters\WorkflowFilter;
use App\Core\BPMS\Http\Requests\CreateWorkflowRequest;
use App\Core\BPMS\Http\Requests\UpdateWorkflowRequest;
use App\Core\BPMS\Mappers\WorkflowMapper;
use App\Core\BPMS\Services\CreateWorkflow;
use App\Core\BPMS\Services\UpdateWorkflow;
use App\Core\General\Services\ResponseFactory\JsonResponse;
use App\Core\General\Services\ResponseFactory\WebResponse;
use App\Core\Media\Services\Contracts\MediaService;
use App\Modules\HR\Shared\Entities\Position;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class WorkflowController
{
    public function __construct(
        private MediaService $mediaService
    ) {
    }

    public function list(Request $request)
    {
        $workflows = (new WorkflowFilter())
            ->with([
                'states' => static function ($query): void {
                    $query->withCount('tasks');
                },
                'variables',
                'manager',
            ])
            ->search($request->get('s'))
            ->orderByDesc('created_at')
            ->paginate(config('pagination.default_per_page'))
        ;

        return WebResponse::view(
            'modules.bpms.workflow.list',
            compact('workflows')
        );
    }

    public function create()
    {
        $defaultInitiator = Position::query()->whereNameEn('manager')->first();

        return WebResponse::view(
            'modules.bpms.workflow.form',
            compact('defaultInitiator')
        );
    }

    public function store(
        CreateWorkflowRequest $request,
        CreateWorkflow $createWorkflow
    ) {
        $workflow = $createWorkflow->execute(
            WorkflowMapper::requestMap($request, Auth::user())
        );

        return JsonResponse::success(
            trans('bpms::success-messages.workflow_stored'),
            [
                'backUrl' => route('bpms.workflow.edit', $workflow->getKey()),
            ]
        );
    }

    public function update(
        UpdateWorkflowRequest $request,
        Workflow $workflow,
        UpdateWorkflow $updateWorkflow
    ) {
        $workflow = $updateWorkflow->execute(
            $workflow,
            WorkflowMapper::requestMap($request, Auth::user())
        );

        return JsonResponse::success(
            trans('bpms::success-messages.workflow_stored'),
            [
                'backUrl' => safe_route('bpms.workflow.edit', $workflow->getKey()),
            ]
        );
    }

    public function delete(Workflow $workflow)
    {
        $workflow->delete();

        return JsonResponse::success(
            trans('bpms::success-messages.workflow_deleted')
        );
    }

    public function toggleDefault(Workflow $workflow)
    {
        if ($workflow->is_default) {
            return JsonResponse::unprocessableEntity(
                trans('bpms::error-messages.workflow_toggle_default_failed', [
                    'type' => $workflow->type->toPersian(),
                ])
            );
        }

        Workflow::query()
            ->where('id', '!=', $workflow->id)
            ->where('type', '=', $workflow->type)
            ->update([
                'is_default' => false,
            ])
        ;

        $workflow->is_default = true;
        $workflow->save();

        return JsonResponse::success(
            trans('bpms::success-messages.default_workflow_toggled', [
                'type' => $workflow->type->toPersian(),
            ])
        );
    }
}
