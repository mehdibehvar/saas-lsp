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
use App\Core\General\Services\ResponseFactory\WebResponse;
use App\Core\Media\Services\Contracts\MediaService;
use App\Core\Term\Repositories\TermRepository;
use App\Modules\CMS\DTOs\UpdatePostDTO;
use App\Modules\CMS\Entities\Post;
use App\Modules\CMS\Enums\PostStatus;
use App\Modules\CMS\Validators\UpdatePostValidator;
use Illuminate\Http\Request;

class PostUpdateController
{
    public function __construct(
        private TermRepository $termRepository,
        private readonly MediaService $mediaService
    ) {}

    public function update(Request $request, Post $post)
    {
        $updatePostValidators = UpdatePostValidator::validateOrFail($request->all());
        $updatePostDTO        = UpdatePostDTO::fromRequest($updatePostValidators->all());

        $post->update($updatePostDTO->getUpdateData());

        $this->termRepository->syncTerms($post, $updatePostDTO->getTags(), $updatePostDTO->getCategories(), (int) $updatePostDTO->getMainCategory());

        return WebResponse::redirectWithParameter('cms.post.edit', (string)$post->id);
    }

    public function moveToTrash(Request $request, Post $post)
    {
        if (PostStatus::Trash === $post->status) {
            return JsonResponse::badRequest('مقاله از قبل در زباله دان میباشد');
        }

        $post->status = PostStatus::Trash;
        $post->save();

        return JsonResponse::success('مقاله به زباله دان انتقال یافت');
    }
}
