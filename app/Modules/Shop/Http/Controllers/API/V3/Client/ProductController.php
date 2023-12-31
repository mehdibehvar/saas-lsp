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

namespace App\Modules\Shop\Http\Controllers\API\V3\Client;

use App\Http\Controllers\BaseClientAPIController;
use App\Modules\Shop\Http\Transformers\V3\Client\ProductFilterTransformer;
use App\Modules\Shop\Http\Transformers\V3\Client\ProductTransformer;
use App\Modules\Shop\Repositories\ProductRepository;
use Illuminate\Http\Request;

class ProductController extends BaseClientAPIController
{
    public function __construct()
    {
        parent::__construct(resolve(ProductRepository::class), resolve(ProductTransformer::class));
    }

    public function filter(Request $request)
    {
        $filterData = $this->repository->filterAllCategories();

        if ($request->filled('category_id')) {
            $categoryId = $request->get('category_id');
            $filterData = $this->repository->filterByCategory($categoryId);
        }

        $minPrice = $filterData['variants']->min('price_percent');
        $maxPrice = $filterData['variants']->max('price_percent');
        $data     = [
            'attributes' => $filterData['attributes'],
            'categories' => $filterData['categories'],
            'min_price'  => null === $minPrice ? 0 : $minPrice,
            'max_price'  => null === $maxPrice ? 0 : $maxPrice,
        ];

        return $this->response->success((new ProductFilterTransformer($request))->transformOne($data)->toArray());
    }
}
