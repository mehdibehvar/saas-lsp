<?php

namespace App\Modules\LMS\QC\Http\Controllers\API\V1;

use App\Core\General\DTOs\APIDTO;
use App\Core\General\Services\ResponseFactory\JsonResponse;
use App\Core\Media\Enums\MediaCollectionEnum;
use App\Core\Media\Enums\MediaTransformTypeEnum;
use App\Core\Media\Utilities\MediaTransformUtility;
use App\Http\Controllers\Controller;
use App\Modules\LMS\Product\Entities\ProductItem;
use App\Modules\LMS\QC\DTOs\ReviewDTO;
use App\Modules\LMS\QC\Entities\Review;
use App\Modules\LMS\QC\Enums\ReviewRate;
use App\Modules\LMS\QC\Enums\ReviewType;
use App\Modules\LMS\QC\Events\UpdateProductOverallReview;
use App\Modules\LMS\QC\Http\Filters\ReviewFilter;
use App\Modules\LMS\QC\Repositories\ReviewRepository;
use App\Modules\LMS\QC\Validators\API\AddReviewValidator;
use Illuminate\Database\Eloquent\Relations\MorphTo;
use Illuminate\Http\Request;

class ReviewController extends Controller
{
    public function list(Request $request)
    {
        $reviewsFilter = new ReviewFilter();
        $reviewQuery = $reviewsFilter
            ->with(['user', 'entity' => function (MorphTo $morphTo) {
                $morphTo->constrain(
                    [
                        ProductItem::class => function ($query) {
                            $query->withTrashed()->with(['product' => fn ($query) => $query->withTrashed()]);
                        },
                    ]
                );
            }])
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

            $dto = new ReviewDTO(
                $productItem,
                $user->id,
                ReviewRate::tryFrom($addReviewValidator->get('rate')),
                $addReviewValidator->get('comment'),
            );
            $review = resolve(ReviewRepository::class)->createReview($dto);

            UpdateProductOverallReview::dispatch($productItem);

        } catch (\Exception $exception) {
            return JsonResponse::unprocessableEntity($exception->getMessage());
        }

        return JsonResponse::success('ایجاد شد', $review->toArray());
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
        $reviews = $reviewFilter
            ->with($apiDTO->getWith())
            ->orderByDesc('created_at')
            ->cloneQuery();

        if ($type === ReviewType::ItemReview->value) {
            $reviews = $reviews->where('entity_type', ReviewType::ItemReview->getMorphClass())
                ->where('entity_id', $id)
                ->get();
        } else {
            $reviews = $reviews->where('entity_type', ReviewType::ProductReview->getMorphClass())
                ->whereHas('entity', fn ($query) => $query->where('product_id', $id))
                ->get();
        }
        $reviews->each(function ($review) {
            $review->user->avatar = MediaTransformUtility::handle($review->user, MediaCollectionEnum::AVATAR, MediaTransformTypeEnum::IMAGE);
        });

        return JsonResponse::success('', $reviews->toArray());
    }

    public function stats(Request $request, $id)
    {
        $stats = Review::query()
            ->selectRaw('rate, count(user_id) as users_count')
            ->where('entity_type', ReviewType::ItemReview->getMorphClass())
            ->where('entity_id', $id)
            ->groupBy('rate')
            ->get();

        $stats->groupBy(fn ($item) => $item->rate->value);
        $stats = collect($stats->toArray())->keyBy('rate');

        return JsonResponse::success('', $stats);
    }
}
