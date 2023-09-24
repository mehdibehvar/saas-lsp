<?php

namespace App\Modules\LMS\Enrollment\Http\Controllers\API;

use App\Core\General\Services\ResponseFactory\JsonResponse;
use App\Core\User\Facades\UserService;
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
            ->with(['item.product'])
            ->where('user_id', UserService::userId())
            ->get();

        $userChapterEnrollments = [];
        foreach ($chapterEnrollments as $chapterEnrollment) {
            $product = $chapterEnrollment->item->product;
            $chapter = $chapterEnrollment->item->toArray();
            $chapter['first_item'] = $chapterEnrollment->item->firstItemOfChapter()?->toArray();
            $userChapterEnrollments[$product->title][] = $chapter;
        }

        return JsonResponse::success('', $userChapterEnrollments);
    }
}
