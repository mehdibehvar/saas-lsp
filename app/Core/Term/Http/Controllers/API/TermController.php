<?php

namespace App\Core\Term\Http\Controllers\API;

use App\Core\General\DTOs\APIDTO;
use App\Core\General\Services\ResponseFactory\JsonResponse;
use App\Core\Term\Http\Filters\TermFilter;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class TermController extends Controller
{
    public function list(Request $request)
    {
        $apiDto = APIDTO::fromRequest($request);
        $termsFilter = (new TermFilter())
            ->withCount('posts')
            ->byType($request->get('type'))
            ->byModule($request->get('module'));

        $terms = $apiDto->filterInstance($termsFilter);

        if ($request->has('order_by')) {
            $terms = $terms->orderBy('id', $request->get('order_by'));
        }

        $terms = $terms->paginate($request->get('per_page') ?? config('pagination.default_per_page'), $apiDto->getColumns());

        return JsonResponse::success('', $terms->toArray());
    }

    public function find(Request $request, $id)
    {
        $apiDto = APIDTO::fromRequest($request);
        $termsFilter = new TermFilter();
        $term = $termsFilter
            ->with($apiDto->getWith())
            ->cloneQuery()
            ->orWhere('slug', $id)
            ->orWhere('id', $id)
            ->first();

        return JsonResponse::success('', $term->toArray());
    }
}
