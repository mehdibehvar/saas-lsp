<?php

namespace App\Core\BPMS\Http\Controllers;

use App\Core\BPMS\Entities\Workflow;
use App\Core\BPMS\Entities\WorkflowVariable;
use App\Core\BPMS\Http\Requests\CreateWorkflowVariableRequest;
use App\Core\BPMS\Http\Requests\UpdateWorkflowVariableRequest;
use App\Core\BPMS\Mappers\VariableMapper;
use App\Core\BPMS\Services\CreateVariable;
use App\Core\BPMS\Services\UpdateVariable;
use App\Core\General\Services\ResponseFactory\JsonResponse;

class WorkflowVariableController
{
    public function create(
        CreateWorkflowVariableRequest $request,
        Workflow $workflow,
        CreateVariable $createVariable
    ) {
        $createVariable->execute(
            VariableMapper::requestMap($request, $workflow)
        );

        return JsonResponse::success(
            'متغیر فرایند با موفقیت ذخیره شد.',
            [
                'backUrl' => safe_route(
                    'bpms.workflow.edit',
                    [
                        'workflow' => $workflow->id,
                        'tab' => 'variables'
                    ]
                )
            ]
        );
    }

    public function update(
        UpdateWorkflowVariableRequest $request,
        Workflow $workflow,
        WorkflowVariable $variable,
        UpdateVariable $updateVariable
    ) {
        $updateVariable->execute(
            $variable,
            VariableMapper::requestMap($request, $workflow)
        );

        return JsonResponse::success(
            'متغیر فرایند با موفقیت ذخیره شد.',
            [
                'backUrl' => route(
                    'bpms.workflow.edit',
                    [
                        'workflow' => $workflow->id,
                        'tab' => 'variables'
                    ]
                )
            ]
        );
    }

    public function delete(Workflow $workflow, WorkflowVariable $variable)
    {
        $variable->delete();

        return JsonResponse::success(
            'متغیر فرایند با موفقیت حذف شد.',
            [
                'backUrl' => route(
                    'bpms.workflow.edit',
                    [
                        'workflow' => $workflow->id,
                        'tab' => 'variables'
                    ]
                )
            ]
        );
    }
}
