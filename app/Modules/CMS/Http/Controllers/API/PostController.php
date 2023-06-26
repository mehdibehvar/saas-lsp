<?php

namespace App\Modules\CMS\Http\Controllers\API;

use App\Core\General\DTOs\APIDTO;
use App\Core\General\Services\ResponseFactory\JsonResponse;
use App\Http\Controllers\Controller;
use App\Modules\CMS\Entities\Post;
use App\Modules\CMS\Enums\PostStatus;
use App\Modules\CMS\Http\Filters\PostFilter;
use App\Modules\CMS\Http\Resources\PostResource;
use App\Modules\CMS\Validators\SignalValidator;
use Illuminate\Http\Request;

class PostController extends Controller
{
    public function list(Request $request)
    {
        $apiDTO = APIDTO::fromRequest($request);

        $postsFilter = (new PostFilter());
        $posts = $apiDTO->filterInstance($postsFilter);

        if ($request->has('order_by')) {
            $posts = $posts->orderBy('id', $request->get('order_by'));
        } else {
            $posts = $posts->orderByDesc('id');
        }

        $posts = $posts->where('status', PostStatus::Published)
            ->paginate($request->get('per_page') ?? config('pagination.default_per_page'), $apiDTO->getColumns());

        PostResource::collection($posts);

        return JsonResponse::success('', ($posts?->toArray() ?? []));
    }

    public function find(Request $request, $id)
    {
        $apiDTO = APIDTO::fromRequest($request);

        $postsFilter = new PostFilter();
        $post = $postsFilter
            ->with($apiDTO->getWith())
            ->cloneQuery()
            ->orWhere('slug', $id)
            ->orWhere('id', $id)
            ->first();

        if (is_null($post)) {
            return JsonResponse::notFound('');
        }

        return PostResource::make($post)
            ->additional(['success' => 'true', 'message' => '']);
    }

    public function param(Request $request)
    {
        $posts = (new PostFilter())
            ->with($request->get('with') ?? [])
            ->queryParams($request->except(['with', 'per_page', 'page', 'order-by', 'dir', 'count', 'custom_params']) ?? []);

        if ($request->has('order-by')) {
            $posts = $posts->orderBy($request->get('order-by'), ($request->get('dir') ?? 'desc'));
        }
        $customParams = $request->get('custom_params');
        $columns = $customParams['columns'] ?? ['*'];

        if ($request->has('count') and is_numeric($request->get('count'))) {
            $posts = $posts->take($request->get('count'))->get();
        } else {
            $posts = $posts->paginate($request->get('per_page') ?? config('pagination.default_per_page'), $columns, 'page', $request->get('page'));
        }

        $posts = PostResource::collection($posts);

        return JsonResponse::success('', ($posts?->toArray($request) ?? []));
    }

    public function signal(Request $request, Post $post)
    {
        $signalValidator = SignalValidator::fromRequest($request->all());
        if ($signalValidator->hasErrors()) {
            return JsonResponse::unprocessableEntity($signalValidator->errorsForApi()[0]);
        }

        try {
            $post->signal($signalValidator->get('type'), $signalValidator->get('value'))->save();
        } catch (\Exception $exception) {
            return JsonResponse::unprocessableEntity($exception->getMessage());
        }

        return JsonResponse::success('اعمال شد');
    }
}
