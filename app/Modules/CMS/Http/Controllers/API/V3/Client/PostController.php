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

namespace App\Modules\CMS\Http\Controllers\API\V3\Client;

use App\Criteria\RequestCriteria;
use App\Http\Controllers\BaseClientAPIController;
use App\Http\Requests\BaseSignalRequest;
use App\Models\BaseModel;
use App\Modules\CMS\Criteria\TerminologyPostsCountsCriteria;
use App\Modules\CMS\Criteria\TerminologyStartWithWordCriteria;
use App\Modules\CMS\Http\Transformers\V3\Client\PostTransformer;
use App\Modules\CMS\Repositories\PostRepository;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Prettus\Repository\Exceptions\RepositoryException;

class PostController extends BaseClientAPIController
{
    public function __construct()
    {
        parent::__construct(resolve(PostRepository::class), resolve(PostTransformer::class));
    }

    public function index(Request $request): JsonResponse
    {
        $this->repository->pushCriteria(new RequestCriteria($this->transformer, $request));
        $this->repository->with(['media', 'user.media']);

        $collection = $this->repository->paginate($request->get('per_page'));

        return $this->response->success($this->transformer->transformMany($collection)->toArray());
    }

    public function show(int|string $identifier, Request $request, ?string $field = 'id'): JsonResponse
    {
        $model = $this->repository
            ->whereUnique($field, $identifier)
            ->pushCriteria((new RequestCriteria($this->transformer, $request))->offCondition())
            ->firstOrFail()
        ;

        $relatedPosts = $this->repository->getRelatedPosts($model);
        $this->transformer->pushKeyValue('related_posts', $relatedPosts, $this->transformer);

        return $this->response->success($this->transformer->transformOne($model)->toArray());
    }

    public function signal(BaseModel|int $model, BaseSignalRequest $request): JsonResponse
    {
        $model = $this->repository->find($model);

        $model->signal(str($request->get('type'))->plural()->value(), $request->get('value', 1))->save();

        return parent::signal($model, $request);
    }

    /**
     * Getting Terminology posts and applying searches based on letter, tag and title on it.
     *
     * @throws RepositoryException
     */
    public function terminologyIndex(Request $request): JsonResponse
    {
        $model = $this->repository
            ->pushCriteria(new RequestCriteria($this->transformer, $request))
        ;
        if ($request->get('startWith')) {
            $model->pushCriteria(new TerminologyStartWithWordCriteria($request->get('startWith')));
        }
        $collection = $this->repository->paginate($request->get('per_page'));

        return $this->response->success($this->transformer->transformMany($collection)->toArray());
    }

    /**
     * Apply criteria on the repository to get the count of posts of the terminology type.
     *
     * @throws RepositoryException
     */
    public function terminologyPostsCount(Request $request): JsonResponse
    {
        $postsCount = $this->repository
            ->pushCriteria(TerminologyPostsCountsCriteria::class)->first()
        ;

        return $this->response->success($postsCount);
    }
}
