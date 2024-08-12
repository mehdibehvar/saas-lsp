<?php

namespace App\Core\BPMS\Http\Controllers;

use App\Core\BPMS\Entities\Task;
use App\Core\BPMS\Enums\WorkflowType;
use App\Core\BPMS\Services\TaskSearch\CRMSearchParams;
use App\Core\BPMS\Services\TaskSearch\SearchService;
use App\Core\BPMS\Validators\TaskGloballySearchValidator;
use App\Core\General\Services\ResponseFactory\JsonResponse;
use App\Core\General\Services\ResponseFactory\WebResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class TaskGloballySearchController
{
    public function search(Request $request, SearchService $searchService)
    {
        $validator = TaskGloballySearchValidator::fromRequest($request->all());
        if ($validator->hasErrors()) {
            return JsonResponse::unprocessableEntity($validator->errorsForApi()[0]);
        }

        $searchKey = $validator->get('s');
        $type = $validator->get('type');
        $params = (new CRMSearchParams(Auth::user()))
            ->setSearchKey($searchKey)
            ->setType(WorkflowType::from($type));
        $tasksSearchResult = $searchService->execute(Task::query(), $params)
            ->withCount(['followups'])
            ->has('workflow')
            ->with(['user', 'user.media', 'owner', 'owner.media', 'entity', 'state', 'workflow'])
            ->orderBy('next_followup_date')
            ->get();

        $html = WebResponse::viewRender(
            'modules.bpms.components._globally-search-result',
            compact('tasksSearchResult', 'searchKey', 'type')
        );

        return JsonResponse::success('', compact('html'));
    }

}
