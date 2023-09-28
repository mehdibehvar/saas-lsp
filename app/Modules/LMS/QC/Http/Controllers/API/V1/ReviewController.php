<?php

namespace App\Modules\LMS\QC\Http\Controllers\API\V1;

use App\Core\General\DTOs\APIDTO;
use App\Core\General\Services\ResponseFactory\JsonResponse;
use App\Http\Controllers\Controller;
use App\Modules\LMS\Product\Entities\ProductItem;
use App\Modules\LMS\QC\Entities\Review;
use App\Modules\LMS\QC\Enums\ReviewStatus;
use App\Modules\LMS\QC\Enums\ReviewType;
use App\Modules\LMS\QC\Events\UpdateProductOverallReview;
use App\Modules\LMS\QC\Http\Filters\ReviewFilter;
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
            ->find($id);

        return JsonResponse::success('', ($review?->toArray() ?? []));
    }

    public function create(Request $request)
    {
        $addReviewValidator = AddReviewValidator::fromRequest($request->all());
        if ($addReviewValidator->hasErrors() or $addReviewValidator->hasCustomError()) {
            return JsonResponse::unprocessableEntity($addReviewValidator->errorsForApi()[0]);
        }
        try {
            $user = $request->user();

            $productItem = ProductItem::find($addReviewValidator->get('item_id'));
            $review = Review::newForItem(
                $productItem,
                $user->id,
                $addReviewValidator->get('comment') ?? '',
                $addReviewValidator->get('rate')
            );

            $review->status = ReviewStatus::PublicReview;
            $review->save();

            UpdateProductOverallReview::dispatch($productItem);

        } catch (\Exception $exception) {
            return JsonResponse::unprocessableEntity($exception->getMessage());
        }

        $createdReview = Review::query()
            ->where('type', ReviewType::ItemReview)
            ->where('item_id', $productItem->id)
            ->where('product_id', $productItem->product_id)
            ->where('user_id', $user->id)
            ->first();

        return JsonResponse::success('ایجاد شد', $createdReview->toArray());
    }

    public function update(Request $request)
    {
        if (!$request->has('review_id')) {
            return JsonResponse::unprocessableEntity('آیدی فیدبک الزامی است');
        }
        try {
            $review = Review::query()->find($request->get('review_id'));
            if(!$review){
                return JsonResponse::notFound('فیدبک پیدا نشد');
            }

            $review?->update([
                'rate' => $request->get('rate') ?? $review?->rate,
                'comment' => $request->get('comment') ?? $review?->comment,
            ]);

            $productItem = ProductItem::query()->find($review->item_id);

            UpdateProductOverallReview::dispatch($productItem);

        } catch (\Exception $exception) {
            return JsonResponse::unprocessableEntity($exception->getMessage());
        }

        return JsonResponse::success('بروزرسانی انجام شد', $review->toArray());
    }

    public function getByType(Request $request, $id, $type)
    {
        if (!in_array($type, [ReviewType::ItemReview->value, ReviewType::ProductReview->value])) {
            return JsonResponse::notFound('');
        }
        $apiDTO = APIDTO::fromRequest($request);

        $reviewFilter = new ReviewFilter();
        $review = $reviewFilter
            ->with($apiDTO->getWith())
            ->orderBy('created_at', 'DESC')
            ->cloneQuery();

        if ($type == ReviewType::ItemReview->value) {
            $review = $review->where('type', ReviewType::ItemReview->value)->where('item_id', $id)->get();
        } else {
            $review = $review->where('type', ReviewType::ProductReview->value)->where('product_id', $id)->get();
        }

        return JsonResponse::success('', $review->toArray());
    }

    public function stats(Request $request, $id)
    {
        $stats = Review::query()
            ->selectRaw('rate, count(user_id) as users_count')
            ->where('type', ReviewType::ItemReview)
            ->where('item_id', $id)
            ->groupBy('rate')
            ->get()
            ->keyBy('rate')
            ->toArray();

        return JsonResponse::success('', $stats);
    }
}
