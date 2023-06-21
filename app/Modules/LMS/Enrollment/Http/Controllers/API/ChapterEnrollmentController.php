<?php

namespace App\Modules\LMS\Enrollment\Http\Controllers\API;

use App\Core\General\Services\ResponseFactory\JsonResponse;
use App\Http\Controllers\Controller;
use App\Modules\LMS\Enrollment\Entities\ChapterEnrollment;
use App\Modules\LMS\Enrollment\Http\Filters\ChapterEnrollmentFilter;
use App\Modules\LMS\Product\Entities\Product;
use App\Modules\LMS\Product\Entities\ProductItem;
use Illuminate\Http\Request;

class ChapterEnrollmentController extends Controller
{
    public function getUserChapterEnrollments(Request $request)
    {
        $chapterEnrollments = ChapterEnrollment::query()
            ->where('user_id', $request->user()->id)
            ->get();

        $userChapterEnrollments = [];
        foreach ($chapterEnrollments as $chapterEnrollment) {
            $productItem = ProductItem::find($chapterEnrollment->chapter_id);
            $product = Product::find($productItem->product_id);
            $userChapterEnrollments[$product->title][] = $productItem->toArray();
        }

        return JsonResponse::success('', $userChapterEnrollments);
    }
}
