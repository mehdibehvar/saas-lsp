<?php

namespace App\Modules\LMS\QC\Http\Controllers\API\V1;

use App\Core\General\DTOs\APIDTO;
use App\Core\General\Services\ResponseFactory\JsonResponse;
use App\Http\Controllers\Controller;
use App\Modules\LMS\Enrollment\Entities\Enrollment;
use App\Modules\LMS\Product\Entities\ProductItem;
use App\Modules\LMS\QC\Entities\Review;
use App\Modules\LMS\QC\Http\Filters\ReviewFilter;
use App\Modules\LMS\QC\Http\Controllers\Review\ReviewController as WebReviewController;
use App\Modules\LMS\QC\Validators\API\AddReviewValidator;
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

    public function create(Request $request)
    {
        $addReviewValidator = AddReviewValidator::fromRequest($request->all());
        if ($addReviewValidator->hasErrors() or $addReviewValidator->hasCustomError()) {
            return JsonResponse::unprocessableEntity($addReviewValidator->errorsForApi()[0]);
        }
        try {
            $user = $request->user();

            Review::newForItem(
                (ProductItem::find($addReviewValidator->get('item_id'))),
                $user->id,
                $addReviewValidator->get('comment') ?? '',
                $addReviewValidator->get('rate')
            )->save();

        } catch (\Exception $exception) {
            return JsonResponse::unprocessableEntity($exception->getMessage());
        }

        return JsonResponse::success('ایجاد شد');
    }
}
