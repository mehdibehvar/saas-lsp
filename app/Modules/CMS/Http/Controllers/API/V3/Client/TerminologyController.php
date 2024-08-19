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

use App\Core\Term\Criteria\TerminologyPostsMostUsedTagsCriteria;
use App\Core\Term\Repositories\TermRepository;
use App\Criteria\RequestCriteria;
use App\Http\Controllers\BaseClientAPIController;
use App\Modules\CMS\Criteria\TerminologyPostsByTagCriteria;
use App\Modules\CMS\Criteria\TerminologyPostsByWordCriteria;
use App\Modules\CMS\Criteria\TerminologyPostsCountsCriteria;
use App\Modules\CMS\Http\Transformers\V3\Client\TerminologyTransformer;
use App\Modules\CMS\Repositories\TerminologyRepository;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Prettus\Repository\Exceptions\RepositoryException;

/**
 * Terminology Post Type Controller.
 */
class TerminologyController extends BaseClientAPIController
{
    public function __construct(
        protected TerminologyRepository $terminologyRepository,
        protected TermRepository $termRepository,
        protected TerminologyTransformer $terminologyTransformer,
    ) {
        parent::__construct($terminologyRepository, $terminologyTransformer);
    }

    /**
     * Getting Terminology posts and applying searches based on letter, tag and title on it.
     *
     * @throws RepositoryException
     */
    public function index(Request $request): JsonResponse
    {
        $model = $this->terminologyRepository
            ->terminology()
            ->pushCriteria(new RequestCriteria($this->terminologyTransformer, $request))
        ;
        if ($request->get('letter')) {
            $model->pushCriteria(new TerminologyPostsByWordCriteria($request->get('letter')));
        }
        if ($request->get('tag')) {
            $model->pushCriteria(new TerminologyPostsByTagCriteria($request->get('tag')));
        }
        $collection = $this->terminologyRepository->paginate($request->get('per_page'));

        return $this->response->success($this->terminologyTransformer->transformMany($collection));
    }

    /**
     * Apply criteria on the repository to get the count of posts of the terminology type.
     *
     * @throws RepositoryException
     */
    public function terminologyPostsCount(Request $request): JsonResponse
    {
        $postsCount = $this->terminologyRepository
            ->terminology()
            ->pushCriteria(TerminologyPostsCountsCriteria::class)->first()
        ;

        return $this->response->success($postsCount);
    }

    /**
     * Apply criteria on the repository to get the most used tags of posts of the terminology type.
     *
     * @throws RepositoryException
     */
    public function mostUsedTerminologyPostsTags(Request $request): JsonResponse
    {
        $tags = $this->termRepository->pushCriteria(TerminologyPostsMostUsedTagsCriteria::class)->all();

        return $this->response->success($tags);
    }
}
