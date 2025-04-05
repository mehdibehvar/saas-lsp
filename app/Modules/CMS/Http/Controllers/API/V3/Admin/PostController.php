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

namespace App\Modules\CMS\Http\Controllers\API\V3\Admin;

use App\Http\Controllers\BaseAdminAPIController;
use App\Modules\CMS\Http\Requests\V3\Admin\PostStoreRequest;
use App\Modules\CMS\Http\Requests\V3\Admin\PostUpdateRequest;
use App\Modules\CMS\Http\Transformers\V3\Admin\PostTransformer;
use App\Modules\CMS\Mappers\PostMapper;
use App\Modules\CMS\Repositories\PostRepository;
use App\Modules\CMS\Services\PostService;
use Illuminate\Http\JsonResponse;

/**
 * PostController class.
 */
class PostController extends BaseAdminAPIController
{
    private readonly PostService $postService;

    public function __construct(
        PostRepository $repository,
        PostTransformer $transformer,
        PostService $postService
    ) {
        parent::__construct($repository, $transformer);
        $this->postService = $postService;
    }

    public function store(PostStoreRequest $request): JsonResponse
    {
        $dto   = PostMapper::requestMap($request, $request->user());
        $model = $this->postService->create($dto);

        return $this->response->successfullyCreated(
            $this->transformer->transformOne($model)->toArray(),
            trans('cms::success-messages.created')
        );
    }

    public function update(int $id, PostUpdateRequest $request): JsonResponse
    {
        $post  = $this->repository->findOrFail($id);
        $dto   = PostMapper::requestMap($request, $request->user(), $post);
        $model = $this->postService->update($dto, $id, $post);

        return $this->response->success(
            $this->transformer->transformOne($model)->toArray(),
            trans('cms::success-messages.updated')
        );
    }

    public function delete(int $id): JsonResponse
    {
        $model = $this->repository->findOrFail($id);

        if ($model->trashed()) {
            return $this->response->failed('پست قبلا حذف شده است');
        }

        $this->repository->delete($id);

        return $this->response->success();
    }
}
