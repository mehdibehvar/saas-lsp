<?php

namespace App\Modules\LMS\QC\Http\Controllers\Review;

use App\Core\General\Services\ResponseFactory\JsonResponse;
use App\Core\General\Services\ResponseFactory\WebResponse;
use App\Core\User\Entities\User;
use App\Modules\LMS\Product\Entities\Product;
use App\Modules\LMS\QC\Entities\Review;
use App\Modules\LMS\QC\Enums\ReviewRate;
use App\Modules\LMS\QC\Enums\ReviewStatus;
use App\Modules\LMS\QC\Http\Filters\ReviewFilter;
use App\Modules\LMS\QC\Validators\Review\CreateNewReviewValidator;
use App\Modules\LMS\QC\Validators\Review\EditReviewValidator;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;

class ReviewController extends Controller
{
    public function list(Request $request)
    {
        $reviewsFilter = new ReviewFilter();
        $reviewQuery = $reviewsFilter
            ->with(['user', 'product'])
            ->search($request->get('s'))
            ->cloneQuery();

        $reviews = $reviewQuery->orderByDesc('id')->paginate(config('pagination.default_per_page'));

        $products = Product::courses()->get();
        $reviewRate = ReviewRate::cases();
        $reviewStatus = ReviewStatus::cases();
        $users = User::all()->take(10);

        return WebResponse::appView('modules.lms.review.list', compact('reviews', 'products', 'reviewRate', 'reviewStatus', 'users'));
    }

    public function add(Request $request)
    {
        $createNewReviewValidator = CreateNewReviewValidator::validateOrFail($request->all());

        Review::newForProduct(
            $createNewReviewValidator->get('product_id'),
            $createNewReviewValidator->get('user_id'),
            $createNewReviewValidator->get('comment'),
            $createNewReviewValidator->get('rate'),
            $createNewReviewValidator->get('audio_url'),
            $createNewReviewValidator->get('video_url'),
        )->save();

        return JsonResponse::success('ریویو ثبت شد');
    }

    public function update(Request $request, Review $review)
    {
        $editReviewValidator = EditReviewValidator::validateOrFail($request->all());

        $review->comment = $editReviewValidator->get('comment');
        $review->criticism = $editReviewValidator->get('criticism');
        $review->rate = $editReviewValidator->get('rate');
        $review->status = ReviewStatus::from($editReviewValidator->get('status'));
        $review->audio_url = $editReviewValidator->get('audio_url');
        $review->video_url = $editReviewValidator->get('video_url');
        $review->save();

        return JsonResponse::success('تغیرات ثبت شد');
    }

}
