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

namespace App\Modules\LMS\Product\Http\Controllers\API\V3\Client;

use App\Criteria\WhereCriteria;
use App\Http\Controllers\BaseClientAPIController;
use App\Modules\LMS\Product\Criterias\GroupByTypeAndCountCriteria;
use App\Modules\LMS\Product\Http\Transformers\V3\Client\ProductTypeTransformer;
use App\Modules\LMS\Product\Repositories\ProductRepository;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class ProductTypeController extends BaseClientAPIController
{
    public function __construct(ProductRepository $repository,ProductTypeTransformer $transformer)
    {
        parent::__construct($repository, $transformer);
    }

    public function index(Request $request): JsonResponse
    {
        $collection = $this->repository
            ->where('is_on_sale', true)
            ->pushCriteria(resolve(GroupByTypeAndCountCriteria::class))
            ->get()
        ;

        $collection = $collection->pluck('type')->toArray();

        return $this->response->success($this->transformer->transform($collection));
    }
}
