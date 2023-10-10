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
    public function search(Request $request)
    {
        $searchKey = $request->get('s');
        if (empty($searchKey)) {
            return JsonResponse::unprocessableEntity('نتیجه ای یافت نشد!');
        }

        $topics = (new TopicSearchService)
            ->setPage($request->get('topics-page', 1))
            ->setPageName('topics-page')
            ->search($searchKey);
        $topics = TopicSearchResource::collection($topics)->response()->getData();

        $posts = (new PostSearchService)
            ->setPage($request->get('posts-page', 1))
            ->setPageName('posts-page')
            ->search($searchKey);
        $posts = PostSearchResource::collection($posts)->response()->getData();

        $courses = (new ProductGlobalSearchService)
            ->setPage($request->get('courses-page', 1))
            ->setPageName('courses-page')
            ->search($searchKey);
        $courses = ProductSearchResource::collection($courses)->response()->getData();

        return JsonResponse::success('', [
            'topics' => $topics,
            'posts' => $posts,
            'courses' => $courses,
        ]);
    }
}
