<?php

namespace App\Modules\LMS\Enrollment\Http\Controllers;

use App\Core\User\Facades\UserService;
use App\Core\User\Http\Resources\Api\V1\UserEnrollmentsResource;
use App\Modules\LMS\Product\Entities\ProductItem;
use App\Modules\LMS\Product\Http\Controllers\API\V1\ProductController as ApiProductController;
use App\Modules\LMS\QC\Http\Controllers\API\V1\ReviewController as APIReviewController;
use App\Core\General\Services\ResponseFactory\WebResponse;
use App\Modules\LMS\Enrollment\Entities\Enrollment;
use App\Modules\LMS\Product\Entities\Product;
use Illuminate\Http\Request;

class UserEnrollmentController
{
    public function list(Request $request)
    {
        $enrollments = Enrollment::with(['product.items'])
            ->where('user_id', $request->user()->id)
            ->paginate($request->get('per_page') ?? config('pagination.default_per_page'));

        $enrollments = UserEnrollmentsResource::collection($enrollments);

        return WebResponse::view('modules.me.enrollment.list', compact('enrollments'));
    }

    public function screen(Request $request, Product $product)
    {
        $apiProductController = new ApiProductController();
        $apiReviewController = new APIReviewController();
        $chapters = collect($apiProductController->chapters($request, $product)->getData(true)['data']['items']);

        $chapterId = $request->get('chapter');
        if ($chapterId) {
            $search = array_search($chapterId, array_column($chapters->toArray(), 'id'));
            $chapter = ($search !== false ? $chapters[$search] : null);
        } else {
            $chapter = $chapters[0];
        }

        $chapterStats = collect($apiProductController
            ->getChapterStats($request, $product, ProductItem::find($chapter['id']))
            ->getData(true)['data']);

        $itemId = $request->get('item');
        if ($itemId) {
            $search = array_search($itemId, array_column($chapter['items'], 'id'));
            $item = ($search !== false ? $chapter['items'][$search] : null);
        } else {
            $item = $chapter['items'][0];
        }

        $nextItem = collect($apiProductController->getNextItem($request, $product, $item['id'])->getData(true)['data']);
        $prevItem = collect($apiProductController->getPrevItem($request, $product, $item['id'])->getData(true)['data']);
        $nextChapter = collect($apiProductController->getNextItem($request, $product, $chapter['id'])->getData(true)['data']);
        $prevChapter = collect($apiProductController->getPrevItem($request, $product, $chapter['id'])->getData(true)['data']);


        $reviews = collect($apiReviewController->getByType($request, $item['id'], 'item')->getData(true)['data']);
        $topics = '';

        return WebResponse::view('modules.me.enrollment.screen', compact('product', 'chapters', 'chapterStats', 'nextItem', 'prevItem', 'nextChapter', 'prevChapter', 'reviews', 'topics'));
    }
}
