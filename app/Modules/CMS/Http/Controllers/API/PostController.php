<?php

namespace App\Modules\CMS\Http\Controllers\API;

use App\Core\Comment\Enums\CommentStatus;
use App\Core\General\DTOs\APIDTO;
use App\Core\General\Services\ResponseFactory\JsonResponse;
use App\Core\RelatedEntity\Entities\RelatedEntity;
use App\Core\RelatedEntity\Services\RelatedEntitiesService;
use App\Http\Controllers\Controller;
use App\Modules\CMS\DTOs\PostListDTO;
use App\Modules\CMS\Entities\Post;
use App\Modules\CMS\Enums\PostStatus;
use App\Modules\CMS\Http\Filters\PostFilter;
use App\Modules\CMS\Http\Resources\API\V1\PostResource;
use App\Modules\CMS\Services\PostCommentService;
use App\Modules\CMS\Services\PostRichCollector;
use App\Modules\CMS\Validators\SignalValidator;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;

class PostController extends Controller
{
    private PostRichCollector $postRichCollector;

    public function __construct()
    {
        $this->postRichCollector = new PostRichCollector();
    }

    public function rich(Request $request)
    {
        return JsonResponse::success('', $this->postRichCollector->fromRequest($request)->result());
    }

    public function list(Request $request)
    {
        $this->postRichCollector->list($request, PostListDTO::fromRequest($request->all()));

        return JsonResponse::success('', $this->postRichCollector->result('list'));
    }

    public function find(Request $request, $id)
    {
        $apiDTO = APIDTO::fromRequest($request);

        $postsFilter = new PostFilter();
        $post = $postsFilter
            ->with($apiDTO->getWith())
            ->withCount([
                'comments'=> function($query){
                    $query->where('status', CommentStatus::Approved->value);
                }
            ])
            ->cloneQuery()
            ->where(function (Builder $query) use ($id){
              $query
                  ->orWhere('slug', $id)
                  ->orWhere('id', $id);
            })
            ->first();

        if (is_null($post)) {
            return JsonResponse::notFound('');
        }

        $postCommentService = new PostCommentService($post);
        $post->comments = $postCommentService->comments();
        $post->mainCategory = $post->mainCategories()->first();
        $post->related_posts = RelatedEntity::query()
            ->where('entity_type', 'cms_posts')
            ->where('entity_id', $post->id)
            ->first()
            ?->related_entities_objects['post'];

        RelatedEntitiesService::update($post);

        return PostResource::make($post)
            ->additional(['success' => 'true', 'message' => '']);
    }

    public function param(Request $request)
    {
        $exceptsColumns = $request->except(['with', 'per_page', 'page', 'order-by', 'dir', 'count', 'custom_params', 'by_category', 'is_featured', 'route', 'type', 'status']) ?? [];
        $customParams = $request->get('custom_params');
        $columns = $customParams[0]['columns'] ?? ['*'];
        $posts = (new PostFilter())
            ->search($request->get('s'))
            ->with(($request->get('with') ?? []))
            ->byCategory($request->get('by_category'))
            ->isFeatured($request->get('is_featured'))
            ->byType($request->get('type'))
            ->byStatus($request->get('status'))
            ->queryParams($exceptsColumns);

        if ($request->has('order-by')) {
            $posts = $posts->orderBy($request->get('order-by'), ($request->get('dir') ?? 'desc'));
        }

        if ($request->has('count') and is_numeric($request->get('count'))) {
            $posts = $posts->take($request->get('count'))->get($columns);
        } else {
            $posts = $posts->paginate($request->get('per_page') ?? config('pagination.default_per_page'), $columns, 'page', ($request->get('page') ?? 1));
        }

        PostResource::collection($posts);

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
