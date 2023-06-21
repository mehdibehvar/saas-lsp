<?php

namespace App\Modules\LMS\Shared\Http\Controllers;

use App\Core\General\Services\ResponseFactory\JsonResponse;
use App\Http\Controllers\Controller;
use App\Modules\LMS\Shared\Services\LMSSearchService;
use Illuminate\Http\Request;

class LMSSearchController extends Controller
{
    public function search(Request $request)
    {
        $searchService = new LMSSearchService($request->get('entity'), $request->get('search'));

        return JsonResponse::success('', $searchService->search());
    }
}
