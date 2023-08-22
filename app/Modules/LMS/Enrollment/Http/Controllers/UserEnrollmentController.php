<?php

namespace App\Modules\LMS\Enrollment\Http\Controllers;

use App\Core\Comment\Entities\Comment;
use App\Core\General\Services\ResponseFactory\JsonResponse;
use App\Core\General\Utilities\Ip;
use App\Core\General\Utilities\PercentageCalculation;
use App\Core\User\Facades\UserService;
use App\Modules\LMS\Enrollment\Entities\EnrollmentLog;
use App\Modules\LMS\Product\Entities\ProductItem;
use App\Modules\LMS\Product\Enums\ProductItemType;
use App\Core\General\Services\ResponseFactory\WebResponse;
use App\Modules\LMS\Enrollment\Entities\Enrollment;
use App\Modules\LMS\Product\Entities\Product;
use App\Modules\LMS\QC\Entities\Review;
use App\Modules\LMS\QC\Enums\ReviewType;
use App\Modules\Support\Entities\Topic;
use App\Modules\Support\Http\Filters\TopicsFilter;
use Carbon\Carbon;
use Illuminate\Http\Request;

class UserEnrollmentController
{
    public function list(Request $request)
    {
        $enrollments = Enrollment::query()
            ->where('entity_type', 'lms_products')
            ->with(['entity'])
            ->where('user_id', $request->user()->id)
            ->whereNull('refunded_at')
            ->get();

        $enrollments->each(function ($enrollment) {
            $enrollment->last_visited_item_id = $this->getLastVisitedItemId($enrollment);
            $enrollment->last_visited_chapter_id = $this->getLastVisitedChapterId($enrollment);
        });

        return WebResponse::view('modules.me.enrollment.list.index', compact('enrollments'));
    }

    public function screen(Request $request, Product $product, $chapterId, $itemId)
    {
        $enrollment = Enrollment::findByUserAndProduct(UserService::userId(), $product->id);
        $chapterItems = ProductItem::with(['log'])->where('parent_id', $chapterId)->whereNotNull('published_at')->orderBy('order')->get();
        $chapter = ProductItem::whereNotNull('published_at')->find($chapterId);
        if (!$chapter) {
            abort(404);
        }

        $chapter = $this->addProgressPercentToChapter($chapter, $enrollment);
        $item = ProductItem::with(['attachments', 'log'])->whereNotNull('published_at')->find($itemId);
        $chapters = $product
            ->items()
            ->whereNotNull('published_at')
            ->where('type', ProductItemType::Chapter)
            ->orderBy('order')
            ->get()
            ->each(function ($chapter) use ($enrollment) {
                return $this->addProgressPercentToChapter($chapter, $enrollment);
            });

        if (!$item) {
            abort(404);
        }

        $topics = (new TopicsFilter())
            ->entityItem($item->getMorphClass(), $item->id)
            ->get();

        $reviews = Review::itemReviews($item->id, null, ['user']);
        $reviewsCount = $reviews->groupBy('rate');

        EnrollmentLog::visited($item, $enrollment, UserService::user(), new Ip($request->ip()));

        return WebResponse::view('modules.me.enrollment.screen.index', compact('product', 'chapters', 'chapter', 'chapterItems', 'item', 'enrollment', 'topics', 'reviews', 'reviewsCount'));
    }

    public function home(Request $request, Product $product)
    {
        $chapter = ProductItem::query()
            ->where('type', ProductItemType::Chapter)
            ->where('product_id', $product->id)
            ->whereNotNull('published_at')
            ->orderBy('order')
            ->first();

        $chapterItems = ProductItem::query()
            ->with(['attachments'])
            ->where('parent_id', $chapter->id)
            ->where('product_id', $product->id)
            ->whereNotNull('published_at')
            ->orderBy('order')
            ->get();

        $item = $chapterItems[0] ?? [];

        if ($item) {
            $topics = Topic::query()
                ->where('entity_type', 'lms_product_items')
                ->where('entity_id', $item->id)
                ->orderByDesc('id')
                ->get();

            $reviews = Review::query()
                ->where('type', ReviewType::ItemReview->value)
                ->where('item_id', $item->id)
                ->get();
        }

        return WebResponse::view('modules.me.enrollment.screen.index', compact('product', 'chapter', 'chapterItems', 'item', 'topics', 'reviews'));
    }

    public function completeItem(Request $request, Product $product, $itemId)
    {
        $productItem = ProductItem::find($itemId);
        $enrollment = Enrollment::findByUserAndProduct(UserService::userId(), $product->id);

        EnrollmentLog::completed($productItem, $enrollment, UserService::user(), new Ip($request->ip()));

        $chapter = ProductItem::where('id', $productItem->parent_id)->first();
        $nextItem = $productItem->next();
        if ($nextItem->parent_id != $chapter->id) {
            $chapter = $chapter->next();
        }

        return JsonResponse::success('انجام شد', ['backUrl' => route('me.enrollment.screen', [$product->id, $chapter->id, $nextItem->id])]);
    }

    public function stats(Request $request)
    {
        $user = UserService::user();

        $coursesCount = Enrollment::where('user_id', $user->id)->count();
        $questionsCount = Topic::where('creator_id', $user->id)->count();
        $commentsCount = Comment::where('author_id', $user->id)->count();
        $daysWith7learn = Carbon::parse($user->created_at)->diffInDays(Carbon::now());

        $enrollments = Enrollment::with(['product'])->where('user_id', UserService::user()->id)->get();

        return WebResponse::view('modules.me.stats.index', compact('coursesCount', 'questionsCount', 'commentsCount', 'daysWith7learn', 'enrollments'));
    }

    private function addProgressPercentToChapter($chapter, $enrollment)
    {
        $chapterItemsLog = collect();
        foreach ($chapter->items as $item) {
            $log = EnrollmentLog::where('user_id', UserService::userId())
                ->where('product_item_id', $item->id)
                ->where('enrollment_id', $enrollment->id)
                ->first();

            if (!is_null($log)) {
                $chapterItemsLog->push($log);
            }
        }
        $chapter->progress_percent = PercentageCalculation::twoNumber($chapterItemsLog->count(), $chapter->items->count());

        return $chapter;
    }

    private function getLastVisitedItemId(Enrollment $enrollment)
    {
        $lastVisitedItem = EnrollmentLog::query()
            ->where('enrollment_id', $enrollment->id)
            ->where('user_id', $enrollment->user_id)
            ->orderByDesc('id')
            ->first();

        if ($lastVisitedItem) {
            return $lastVisitedItem->product_item_id;
        }

        return ProductItem::query()
            ->where('product_id', $enrollment->entity->id)
            ->whereNotIn('type', [ProductItemType::Chapter, ProductItemType::Heading])
            ->orderBy('order')
            ->whereNotNull('published_at')
            ->first()
            ->id;
    }

    private function getLastVisitedChapterId(Enrollment $enrollment)
    {
        $enrollmentLog = EnrollmentLog::query()
            ->with(['productItem'])
            ->where('enrollment_id', $enrollment->id)
            ->where('user_id', $enrollment->user_id)
            ->orderByDesc('id')
            ->first();

        if ($enrollmentLog) {
            return ProductItem::query()->where('parent_id', $enrollmentLog->productItem->parent_id)->first()->id;
        }

        return ProductItem::query()
            ->where('product_id', $enrollment->entity->id)
            ->where('type', ProductItemType::Chapter)
            ->whereNotNull('published_at')
            ->orderBy('order')
            ->first()
            ->id;
    }
}
