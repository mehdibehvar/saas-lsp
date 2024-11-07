<?php

namespace App\Modules\LMS\QC\Http\Controllers\Review;

use App\Core\General\Services\ResponseFactory\JsonResponse;
use App\Core\General\Services\ResponseFactory\WebResponse;
use App\Modules\LMS\Product\Entities\Product;
use App\Modules\LMS\Product\Entities\ProductItem;
use App\Modules\LMS\QC\DTOs\ReviewDTO;
use App\Modules\LMS\QC\Entities\Review;
use App\Modules\LMS\QC\Enums\ReviewRate;
use App\Modules\LMS\QC\Enums\ReviewStatus;
use App\Modules\LMS\QC\Http\Filters\ReviewFilter;
use App\Modules\LMS\QC\Repositories\ReviewRepository;
use App\Modules\LMS\QC\Validators\Review\CreateNewReviewValidator;
use App\Modules\LMS\QC\Validators\Review\EditReviewValidator;
use Illuminate\Database\Eloquent\Relations\MorphTo;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;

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

        $reviews = $reviewQuery->orderByDesc('id')->paginate(config('pagination.default_per_page'));

        $products = Product::courses()->get();
        $reviewRate = ReviewRate::cases();
        $reviewStatus = ReviewStatus::cases();

        return WebResponse::view('modules.lms.review.list', compact('reviews', 'products', 'reviewRate', 'reviewStatus'));
    }

    public function add(Request $request)
    {
        $createNewReviewValidator = CreateNewReviewValidator::validateOrFail($request->all());

        $product = Product::query()->find($createNewReviewValidator->get('product_id'));

        $dto = new ReviewDTO(
            $product,
            $createNewReviewValidator->get('user_id'),
            ReviewRate::tryFrom($createNewReviewValidator->get('rate')),
            $createNewReviewValidator->get('comment'),
        );
        resolve(ReviewRepository::class)->createReview($dto);

        return JsonResponse::success('ریویو ثبت شد');
    }

    public function update(Request $request, Review $review)
    {
        $editReviewValidator = EditReviewValidator::validateOrFail($request->all());

        $review->comment = $editReviewValidator->get('comment');
        $review->rate = $editReviewValidator->get('rate');
        $review->status = ReviewStatus::from($editReviewValidator->get('status'));
        $review->save();

        return JsonResponse::success('تغیرات ثبت شد');
    }
}
