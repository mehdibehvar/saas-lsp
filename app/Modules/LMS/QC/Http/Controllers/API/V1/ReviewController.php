<?php

namespace App\Modules\LMS\QC\Http\Controllers\API\V1;

use App\Core\General\DTOs\APIDTO;
use App\Core\General\Services\ResponseFactory\JsonResponse;
use App\Http\Controllers\Controller;
use App\Modules\LMS\QC\Http\Filters\ReviewFilter;
use App\Modules\LMS\QC\Http\Controllers\Review\ReviewController as WebReviewController;
use Illuminate\Http\Request;

class ReviewController extends Controller
{
    public function list(Request $request)
    {
        $reviewsFilter = new ReviewFilter();
        $reviewQuery = $reviewsFilter
            ->with(['user', 'product'])
            ->search($request->get('s'))
            ->cloneQuery();

        $reviews = $reviewQuery
            ->orderByDesc('id')
            ->paginate($request->get('per_page') ?? config('pagination.default_per_page'));

        return JsonResponse::success('', [$reviews->toArray()]);
    }

    public function find(Request $request, $id)
    {
        $apiDTO = APIDTO::fromRequest($request);

        $reviewFilter = new ReviewFilter();
        $review = $reviewFilter
            ->with($apiDTO->getWith())
            ->cloneQuery()
            ->find('id', $id);

        if (is_null($review)) {
            return JsonResponse::notFound('');
        }

        return JsonResponse::success('', $review->toArray());
    }


    public function add(Request $request)
    {
        $reviewController = new WebReviewController();

        try {
            $reviewController->add($request);
        } catch (\Exception $exception) {
            return JsonResponse::unprocessableEntity($exception->getMessage());
        }

        return JsonResponse::success('ایجاد شد');
    }
}
