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
use App\Modules\CMS\Http\Transformers\V3\Client\SeriesTransformer;
use App\Modules\CMS\Repositories\SeriesRepository;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

/**
 * API V3 Controller for managing Series.
 */
class SeriesController extends BaseClientAPIController
{
    public function __construct()
    {
        parent::__construct(resolve(SeriesRepository::class), resolve(SeriesTransformer::class));
    }

    public function index(Request $request): JsonResponse
    {
        $this->repository->pushCriteria(new RequestCriteria($this->transformer, $request));
        $this->repository->with(['media', 'user.media']);

        $collection = $this->repository->paginate($request->get('per_page'));

        return $this->response->success($this->transformer->transformMany($collection));
    }
}
