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
        $enrollments = Enrollment::with(['product'])
            ->where('user_id', $request->user()->id)
            ->get();

        $enrollments = UserEnrollmentsResource::collection($enrollments);

        return WebResponse::view('modules.me.enrollment.list.index', compact('enrollments'));
    }

    public function screen(Request $request, Product $product)
    {
        $apiProductController = new ApiProductController();
        $apiReviewController = new APIReviewController();
        $chapters = collect($apiProductController->chapters($request, $product)->getData(true)['data']['items']);

        $chapterId = $request->get('chapter');
        if ($chapterId) {
            $chapter = ProductItem::with('items')->find($chapterId)->toArray();
        } else {
            $chapter = $chapters->first();
        }


        if ($request->has('item')) {
            $item = ProductItem::find($request->get('item'))->toArray();
        } else {
            $item = $chapter['items'][0] ?? [];
        }

        if (!empty($chapters->toArray()) or (!empty($chapter) and !is_null($chapter))) {
            $chapterStats = collect($apiProductController
                ->getChapterStats($request, $product, ProductItem::find($chapter['id']))
                ->getData(true)['data']);
        }

        if (isset($item['id'])) {
            $nextItem = collect($apiProductController->getNextItem($request, $product, ProductItem::find($item['id']))->getData(true)['data']);
            $prevItem = collect($apiProductController->getPrevItem($request, $product, ProductItem::find($item['id']))->getData(true)['data']);
            $nextChapter = collect($apiProductController->getNextItem($request, $product, ProductItem::find($item['id']))->getData(true)['data']);
            $prevChapter = collect($apiProductController->getPrevItem($request, $product, ProductItem::find($item['id']))->getData(true)['data']);
            $reviews = collect($apiReviewController->getByType($request, $item['id'], 'item')->getData(true)['data']);
        }

        $topics = '';

        return WebResponse::view('modules.me.enrollment.screen.index', compact('product', 'chapters', 'chapterStats', 'nextItem', 'prevItem', 'nextChapter', 'prevChapter', 'reviews', 'topics'));
    }
}
