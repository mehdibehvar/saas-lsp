<?php

namespace App\Modules\LMS\Enrollment\Http\Controllers\API;

use App\Core\General\Services\ResponseFactory\JsonResponse;
use App\Core\User\Facades\UserService;
use App\Http\Controllers\Controller;
use App\Modules\LMS\Enrollment\Entities\Enrollment;
use App\Modules\LMS\Enrollment\Http\Resources\ChapterEnrollmentResourceCollection;
use App\Modules\LMS\Product\Entities\ProductItem;
use App\Modules\LMS\Product\Services\ProductItemNavigationService;
use Illuminate\Http\Request;

class ChapterEnrollmentController extends Controller
{
    private ProductItemNavigationService $productItemNavigationService;

    public function __construct()
    {
        $this->productItemNavigationService = new ProductItemNavigationService();
    }

    public function getUserChapterEnrollments(Request $request)
    {
        $chapterEnrollments = Enrollment::query()
            ->with(['entity.product'])
            ->where('user_id', UserService::userId())
            ->where('entity_type', (new ProductItem())->getMorphClass())
            ->whereNull('refunded_at')
            ->get();

        $chapterEnrollments->each(function ($chapterEnrollment){
            $chapterEnrollment->first_item = $this->productItemNavigationService->firstCourseOfChapter($chapterEnrollment->entity);
        });

        return JsonResponse::success('', ChapterEnrollmentResourceCollection::collection($chapterEnrollments));
    }
}
