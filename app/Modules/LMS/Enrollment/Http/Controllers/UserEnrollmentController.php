<?php

namespace App\Modules\LMS\Enrollment\Http\Controllers;

use App\Core\General\Utilities\PercentageCalculation;
use App\Core\User\Facades\UserService;
use App\Core\User\Http\Resources\Api\V1\UserEnrollmentsResource;
use App\Modules\LMS\Enrollment\Entities\EnrollmentLog;
use App\Modules\LMS\Enrollment\Http\Resources\ChapterResources;
use App\Modules\LMS\Product\Entities\ProductItem;
use App\Modules\LMS\Product\Enums\ProductItemType;
use App\Core\General\Services\ResponseFactory\WebResponse;
use App\Modules\LMS\Enrollment\Entities\Enrollment;
use App\Modules\LMS\Product\Entities\Product;
use Illuminate\Http\Request;

class UserEnrollmentController
{
    public function list(Request $request)
    {
        $enrollments = Enrollment::with(['product'])
            ->where('user_id', $request->user()->id)
            ->get();

        $enrollments = UserEnrollmentsResource::collection($enrollments);

        return WebResponse::view('modules.me.enrollment.list.index', compact('enrollments'));
    }

    public function screen(Request $request, Product $product, $chapterId, $itemId)
    {
        $enrollment = Enrollment::findByUserAndProduct(UserService::userId(), $product->id);
        $chapterItems = ProductItem::where('parent_id', $chapterId)->whereNotNull('published_at')->orderBy('order')->get();
        $chapter = ProductItem::whereNotNull('published_at')->find($chapterId);
        if (!$chapter) {
            abort(404);
        }

        $chapter = $this->addProgressPercentToChapter($chapter, $enrollment);
        $item = ProductItem::with('attachments')->find($itemId)->whereNotNull('published_at');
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

        return WebResponse::view('modules.me.enrollment.screen.index', compact('product', 'chapters', 'chapter', 'chapterItems', 'item', 'enrollment'));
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
}
