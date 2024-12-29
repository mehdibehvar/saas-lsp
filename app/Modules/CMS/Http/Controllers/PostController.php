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

namespace App\Modules\CMS\Http\Controllers;

use App\Core\General\Services\ResponseFactory\JsonResponse;
use App\Core\Media\DTOs\AssignMediaToModelDTO;
use App\Core\Media\Services\Contracts\MediaService;
use App\Core\Term\Repositories\TermRepository;
use App\Core\User\Entities\User;
use App\Modules\CMS\DTOs\CreatePostDTO;
use App\Modules\CMS\Entities\Post;
use App\Modules\CMS\Events\Posts\PostCreated;
use App\Modules\CMS\Events\Posts\PostDeleted;
use App\Modules\CMS\Http\Filters\PostFilter;
use App\Modules\CMS\Validators\CreatePostValidator;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class PostController extends Controller
{
    public function __construct(
        private TermRepository $termRepository,
        private MediaService $mediaService
    ) {
    }

    public function create(Request $request)
    {
        CreatePostValidator::validateOrFail($request->all());
        $createPostDTO = CreatePostDTO::fromRequest($request);

        $data = [
            'title'       => $createPostDTO->getTitle(),
            'slug'        => $createPostDTO->getSlug(),
            'type'        => $createPostDTO->getType(),
            'persona_ids' => $createPostDTO->getPersonaIds(),
            'deadline'    => $createPostDTO->getDeadline(),
            'author_id'   => $createPostDTO->getAuthorId(),
            'note'        => $createPostDTO->getNote(),
            'creator_id'  => Auth::id(),
            'meta'        => [
                'is_featured' => false,
            ],
        ];

        $post = Post::query()->create($data);

        if ($createPostDTO->getUniqueId()) {
            $this->mediaService->assignToModel(new AssignMediaToModelDTO(
                uniqueId: $createPostDTO->getUniqueId(),
                entityId: $post->id,
                entityType: $post->getMorphClass()
            ));
        }

        $this->termRepository->syncTerms(
            $post,
            $createPostDTO->getTags(),
            $createPostDTO->getCategories(),
            (int) $createPostDTO->getMainCategory()
        );

        event(new PostCreated($post, User::find($post->author_id), Auth::user()));

        return JsonResponse::json('پست با موفقیت ایجاد شد!', Response::HTTP_ACCEPTED, [
            'backUrl' => route('cms.post.edit', $post->id),
        ]);
    }

    public function delete(Post $post)
    {
        $post->delete();

        event(new PostDeleted($post, Auth::user()));

        return JsonResponse::success('پست با موفقیت حذف شد!');
    }

    /**
     * Get posts for select input.
     *
     * @return JsonResponse
     *
     * @throws \Exception
     */
    public function getForSelect(Request $request)
    {
        $searchKey = $request->get('s');

        $data = (new PostFilter())
            ->search($searchKey)
            ->select(['id as key', 'title as value'])
            ->latest()
            ->paginate()
            ->toArray()
        ;

        return JsonResponse::success('', compact('data'));
    }
}
