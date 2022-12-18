<?php

namespace Modules\LMS\Http\Controllers\Panel;

use Illuminate\Contracts\Support\Renderable;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;

class ReviewController extends Controller
{
    private static function authorize()
    {
        authorize(['manage_options','manage_reviews']);
    }

    public function list(Request $request): Response
    {
        self::authorize();

        $pagesize = $request->get('pagesize') ?? 30;
        $query = Review::query()->orderBy('created_at', 'desc');
        $reviews = $query->paginate($pagesize);
        $paginator = new Pagination($reviews->total(), $pagesize, $request->get('page') ?? 1);

        return ResponseFactory::view('app.education.reviews.index', compact('reviews', 'paginator'));
    }

    public function add(Request $request): Response
    {
        self::authorize();
        $user_id = $request->get('user_id',[null])[0];
        $product_id = $request->get('product_id',[null])[0];
        $product = Product::find($product_id);
        $comment = $request->get('comment',null);
        $rate = $request->get('rate',null);
        $audio_url = $request->get('audio_url',null);
        $video_url = $request->get('video_url',null);

        $enrollmentExists = Enrollment::exists($user_id,$product_id);
        if(!$enrollmentExists)
            return ResponseFactory::ajax("این کاربر در دوره ثبت نام نیست", 403);

        if(is_null($user_id) || is_null($product_id) || is_null($product))
            return ResponseFactory::ajax("کاربر و یا دوره انتخاب شده نامعتبر است", 403);

        if(mb_strlen($comment) < 20)
            return ResponseFactory::ajax("متن ریویو باید حداقل 20 حرف باشد", 403);

        if(is_null($rate) || !is_numeric($rate))
            return ResponseFactory::ajax("امتیاز کاربر به دوره را وارد نمایید", 403);

        $review = Review::newForProduct($product_id,$user_id,$comment,$rate);
        if(Validation::is_valid_url($audio_url))
            $review->audio_url = $audio_url;
        if(Validation::is_valid_url($video_url))
            $review->video_url = $video_url;

        $review->save();

        return ResponseFactory::ajax('ریویو ثبت شد');
    }

    public function edit(Request $request,$review_id): Response
    {
        self::authorize();
        $review = Review::find($review_id);
        $comment = $request->get('comment',null);
        $criticism = $request->get('criticism',null);
        $rate = $request->get('rate',null);
        $status = $request->get('status',null);
        $audio_url = $request->get('audio_url',null);
        $video_url = $request->get('video_url',null);

        if(is_null($review))
            return ResponseFactory::ajax("ریویو نامعتبر است", 403);

        if(mb_strlen($comment) < 20)
            return ResponseFactory::ajax("متن ریویو باید حداقل 20 حرف باشد", 403);

        if(is_null($rate) || !is_numeric($rate))
            return ResponseFactory::ajax("امتیاز کاربر به دوره را وارد نمایید", 403);

        $review->comment = $comment;
        $review->criticism = $criticism;
        $review->rate = $rate;
        $review->status = ReviewStatus::from_value($status);
        $review->audio_url = $audio_url;
        $review->video_url = $video_url;
        $review->save();

        return ResponseFactory::ajax('تغیرات ثبت شد');
    }

}
