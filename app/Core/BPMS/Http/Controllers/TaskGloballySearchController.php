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

use App\Core\BPMS\Entities\Task;
use App\Core\BPMS\Enums\FollowupType;
use App\Core\BPMS\Http\Requests\TaskGloballySearchRequest;
use App\Core\BPMS\Mappers\SearchParamMapper;
use App\Core\BPMS\Services\TaskSearch\SearchService;
use App\Core\BPMS\Services\TaskSearch\SearchType;
use App\Core\General\Services\ResponseFactory\JsonResponse;
use App\Core\General\Services\ResponseFactory\WebResponse;
use Illuminate\Support\Facades\Auth;

class TaskGloballySearchController
{
    public function search(TaskGloballySearchRequest $request, SearchService $searchService)
    {
        $searchKey         = $request->get('s');
        $type              = $request->get('type');
        $params            = SearchParamMapper::requestMap(Auth::user(), $request);
        $params->searchType = SearchType::GLOBALLY;
        $tasksSearchResult = $searchService->execute(Task::query(), $params)
            ->withCount(
                [
                    'followups' => fn($query) => $query->where('type', '=', FollowupType::Followup),
                    'followups as requests_count' => fn($query) => $query->where('type', '=', FollowupType::Request),
                ]
            )
            ->has('workflow')
            ->with(
                [
                    'user',
                    'user.media',
                    'owner',
                    'owner.media',
                    'entity',
                    'state',
                    'workflow',
                    'source',
                ]
            )
            ->orderBy('state_id')
            ->orderByDesc('priority')
            ->orderBy('next_followup_date')
            ->paginate(config('workflow.screen.pagination.per_page'))
        ;

        if ($tasksSearchResult->isEmpty() && $request->has('page')) {
            return JsonResponse::success('', ['html' => '']);
        }

        $html = WebResponse::viewRender(
            'modules.bpms.components._globally-search-result',
            compact('tasksSearchResult', 'searchKey', 'type')
        );

        return JsonResponse::success('', compact('html'));
    }
}
