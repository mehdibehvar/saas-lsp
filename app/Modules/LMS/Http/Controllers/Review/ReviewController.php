<?php

namespace Modules\LMS\Http\Controllers\Review;

use App\Services\ResponseFactory\JsonResponse;
use App\Services\ResponseFactory\WebResponse;
use Core\User\Entities\User;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Modules\LMS\Entities\Product\Product;
use Modules\LMS\Entities\Review\Review;
use Modules\LMS\Enums\ReviewRate;
use Modules\LMS\Enums\ReviewStatus;
use Modules\LMS\Validators\Review\CreateNewReviewValidator;
use Modules\LMS\Validators\Review\EditReviewValidator;

class ReviewController extends Controller
{
    public function list(Request $request)
    {
        $reviews = Review::orderByDesc('id')->paginate(config('pagination.default_per_page'));

        $products = Product::courses()->get();
        $reviewRate = ReviewRate::cases();
        $users = User::all()->take(10);

        return WebResponse::appView('module.lms.review.list', compact('reviews', 'products', 'reviewRate', 'users'));
    }

    public function add(Request $request)
    {
        $createNewReviewValidator = CreateNewReviewValidator::validateOrFail($request->all());

        Review::newForProduct(
            $createNewReviewValidator->get('product_id'),
            $createNewReviewValidator->get('user_id'),
            $createNewReviewValidator->get('comment'),
            $createNewReviewValidator->get('rate')
        )->save();

        return JsonResponse::success('ریویو ثبت شد');
    }

    public function edit(Request $request, Review $review)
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
