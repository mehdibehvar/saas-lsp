<?php

namespace App\Modules\CMS\Http\Controllers\API;

use App\Core\Comment\Enums\CommentStatus;
use App\Core\General\DTOs\APIDTO;
use App\Core\General\Services\ResponseFactory\JsonResponse;
use App\Core\Media\Enums\MediaCollectionEnum;
use App\Core\Media\Enums\MediaTransformTypeEnum;
use App\Core\Media\Utilities\MediaTransformUtility;
use App\Core\RelatedEntity\Entities\RelatedEntity;
use App\Core\RelatedEntity\Services\RelatedEntitiesService;
use App\Http\Controllers\Controller;
use App\Modules\CMS\DTOs\PostListDTO;
use App\Modules\CMS\DTOs\PostParamDTO;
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
            ->byStatus(PostStatus::Published->value)
            ->with($apiDTO->getWith() + ['user'])
            ->withCount([
                'comments' => function ($query) {
                    $query->where('status', CommentStatus::Approved->value);
                }
            ])
            ->cloneQuery()
            ->where(function (Builder $query) use ($id) {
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
        $post->mainCategory = $post->mainCategory;

        $post->related_posts = RelatedEntity::query()
            ->where('entity_type', Post::class)
            ->where('entity_id', $post->id)
            ->first();

        if (null !== $post->related_posts) {
            $post->related_posts = $post->related_posts->related_entities_objects['post'];
            $post->related_posts = $post->related_posts?->filter(function ($relatedPost) {
                return $relatedPost->status === PostStatus::Published;
            });
            $post->related_posts?->each(function ($post) {
                $post->thumbnail = MediaTransformUtility::handle($post, MediaCollectionEnum::IMAGE, MediaTransformTypeEnum::IMAGE);
                $post->mainCategory = $post->mainCategory;
            });
        }

        RelatedEntitiesService::update($post);

        $postGalleries = MediaTransformUtility::handleMany($post, MediaCollectionEnum::GALLERY);
        $postMedia = MediaTransformUtility::handleMany($post, MediaCollectionEnum::MEDIA);
        $post->media_transformed = array_merge(
            !is_array($postGalleries) ? $postGalleries->toArray() : $postGalleries,
            !is_array($postMedia) ? $postMedia->toArray() : $postMedia
        );

        return PostResource::make($post)
            ->additional(['success' => 'true', 'message' => '']);
    }

    public function param(Request $request)
    {
        $postParamDto = PostParamDTO::fromRequest($request->all());

        $this->postRichCollector->param($request, $postParamDto);

        return JsonResponse::success('', $this->postRichCollector->result($postParamDto->getResponseKeyAs()));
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
