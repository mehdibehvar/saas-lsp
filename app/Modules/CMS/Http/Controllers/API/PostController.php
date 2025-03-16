<?php

declare(strict_types = 1);

/*
 * This file is part of the LSP API and Panels projects
 *
 * Copyright (c) >= 2023 LSP
 *
 * file that was distributed with this source code.
 *
 * Feel free to edit as you please, and have fun.
 * Please follow OOP, SOLID and linux philosophy in development and becarefull about anti-patterns
 *
 * @CTO Mehrdad Dadkhah <dadkhah.ir@gmail.com>
 */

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
        $post        = $postsFilter
            ->byStatus(PostStatus::Published->value)
            ->with($apiDTO->getWith() + ['user'])
            ->withCount([
                'comments' => static function ($query): void {
                    $query->where('status', CommentStatus::Approved->value);
                },
            ])
            ->cloneQuery()
            ->where(static function (Builder $query) use ($id): void {
                $query
                    ->orWhere('slug', $id)
                    ->orWhere('id', $id)
                ;
            })
            ->first()
        ;

        if (null === $post) {
            return JsonResponse::notFound('');
        }

        $postCommentService = new PostCommentService($post);
        $post->comments     = $postCommentService->comments();
        $post->mainCategory = $post->mainCategory;

        $relatedEntity = RelatedEntity::query()
            ->where('entity_type', Post::class)
            ->where('entity_id', $post->id)
            ->first()
        ;

        if (null !== $relatedEntity) {
            // Get the related post IDs from the related_entities field
            $relatedPostIds = $relatedEntity->related_entities['post'] ?? [];

            // Query the posts directly with the status filter
            if (!empty($relatedPostIds)) {
                $post->related_posts = Post::whereIn('id', $relatedPostIds)
                    ->where('status', PostStatus::Published)
                    ->whereNull('deleted_at')
                    ->get()
                ;

                $post->related_posts->each(static function ($relatedPost): void {
                    $relatedPost->thumbnail    = MediaTransformUtility::handle($relatedPost, MediaCollectionEnum::IMAGE, MediaTransformTypeEnum::IMAGE);
                    $relatedPost->mainCategory = $relatedPost->mainCategory;
                });
            } else {
                $post->related_posts = collect();
            }
        } else {
            $post->related_posts = collect();
        }

        RelatedEntitiesService::update($post);

        $postGalleries           = MediaTransformUtility::handleMany($post, MediaCollectionEnum::GALLERY);
        $postMedia               = MediaTransformUtility::handleMany($post, MediaCollectionEnum::MEDIA);
        $post->media_transformed = array_merge(
            !\is_array($postGalleries) ? $postGalleries->toArray() : $postGalleries,
            !\is_array($postMedia) ? $postMedia->toArray() : $postMedia
        );

        return PostResource::make($post)
            ->additional([
                'success' => 'true',
                'message' => '',
            ])
        ;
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
