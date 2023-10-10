<?php

namespace App\Core\General\Http\Controllers;

use App\Core\General\Services\ResponseFactory\JsonResponse;
use App\Modules\CMS\Http\Resources\API\V1\PostSearchResource;
use App\Modules\CMS\Services\PostSearchService;
use App\Modules\LMS\Product\Http\Resources\API\V1\ProductSearchResource;
use App\Modules\LMS\Product\Services\ProductGlobalSearchService;
use App\Modules\Support\Http\Resources\Api\V1\TopicSearchResource;
use App\Modules\Support\Services\TopicSearchService;
use Illuminate\Http\Request;

class GloballySearchController
{
    private const itemsPerPage = 20;

    public function search(Request $request)
    {
        $searchKey = $request->get('s');
        if (empty($searchKey)) {
            return JsonResponse::unprocessableEntity('نتیجه ای یافت نشد!');
        }

        $topics = (new TopicSearchService)
            ->search($searchKey, self::itemsPerPage, 'topics-page', $request->get('topics-page', 1));
        $topics = TopicSearchResource::collection($topics)->response()->getData();

        $posts = (new PostSearchService)
            ->search($searchKey, self::itemsPerPage, 'posts-page', $request->get('posts-page', 1));
        $posts = PostSearchResource::collection($posts)->response()->getData();

        $courses = (new ProductGlobalSearchService)
            ->search($searchKey, self::itemsPerPage, 'courses-page', $request->get('courses-page', 1));
        $courses = ProductSearchResource::collection($courses)->response()->getData();

        return JsonResponse::success('', [
            'topics' => $topics,
            'posts' => $posts,
            'courses' => $courses,
        ]);
    }
}
