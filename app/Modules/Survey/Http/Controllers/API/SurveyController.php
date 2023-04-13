<?php

namespace App\Modules\Survey\Http\Controllers\API;

use App\Core\General\DTOs\APIDTO;
use App\Core\General\Services\ResponseFactory\JsonResponse;
use App\Http\Controllers\Controller;
use App\Modules\Survey\Http\Filters\SurveyFilter;
use Illuminate\Http\Request;

class SurveyController extends Controller
{
    public function list(Request $request)
    {
        $apiDto = APIDTO::fromRequest($request);

        $surveys = $apiDto->filterInstance(new SurveyFilter());

        if ($request->has('order_by')) {
            $surveys = $surveys->orderBy('id', $request->get('order_by'));
        }

        $surveys = $surveys->paginate($request->get('per_page') ?? config('pagination.default_per_page'), $apiDto->getColumns());

        return JsonResponse::success('', ($surveys?->toArray() ?? []));
    }

    public function find(Request $request, $id)
    {
        $apiDTO = APIDTO::fromRequest($request);

        $surveysFilter = new SurveyFilter();
        $surveys = $surveysFilter
            ->with($apiDTO->getWith())
            ->cloneQuery()
            ->orWhere('slug', $id)
            ->orWhere('id', $id)
            ->first();

        return JsonResponse::success('', ($surveys?->toArray() ?? []));
    }
}
