<?php

namespace App\Core\BPMS\Http\Controllers\API;

use App\Core\BPMS\Entities\Task;
use App\Core\BPMS\Entities\Workflow;
use App\Core\BPMS\Services\AutomaticTaskDispatcher;
use App\Core\BPMS\Validators\ConsultationFormValidator;
use App\Core\General\Services\ResponseFactory\JsonResponse;
use Illuminate\Http\Request;

class ConsultationFormController
{
    public function store(Workflow $workflow, Request $request, Task $task)
    {
        $validator = ConsultationFormValidator::fromRequest($request->all());
        if ($validator->hasErrors()) {
            return JsonResponse::unprocessableEntity($validator->errorsForApi()[0]);
        }
        $data = $validator->only([
            'entity_type', 'entity_id', 'full_name',
            'mobile', 'email', 'variable_values'
        ]);
        $task->setData($workflow, $data)->save();
        AutomaticTaskDispatcher::dispatch($task);

        return JsonResponse::success('درخواست مشاوره شما با موفقیت ثبت شد.');
    }
}
