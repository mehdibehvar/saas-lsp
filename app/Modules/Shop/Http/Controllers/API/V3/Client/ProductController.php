<?php

namespace App\Modules\Shop\Http\Controllers\API\V3\Client;

use App\Http\Controllers\BaseClientAPIController;
use App\Http\Requests\BaseSignalRequest;
use App\Modules\CMS\Repositories\PostRepository;
use App\Modules\CMS\Http\Transformers\V3\Client\PostTransformer;
use App\Modules\Shop\Http\Transformers\V3\Client\ProductFilterTransformer;
use App\Modules\Shop\Http\Transformers\V3\Client\ProductTransformer;
use App\Modules\Shop\Repositories\ProductRepository;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class ProductController extends BaseClientAPIController
{
    public function __construct()
    {
        parent::__construct(resolve(ProductRepository::class), resolve(ProductTransformer::class));
    }

    public function filter(Request $request)
    {
        if ($request->filled('category_id')) {
            $categoryId = $request->get('category_id');
            $filterData = $this->repository->filterByCategory($categoryId);
        } else {
            $filterData = $this->repository->filterAllCategories();
        }

        $minPrice = $filterData['variants']->min('price_percent');
        $maxPrice = $filterData['variants']->max('price_percent');
        $data = [
            'attributes' => $filterData['attributes'],
            'categories' => $filterData['categories'],
            'min_price' => $minPrice === null ? 0 : $minPrice,
            'max_price' => $maxPrice === null ? 0 : $maxPrice,
        ];

        return $this->response->success((new ProductFilterTransformer($request))->transformOne($data)->toArray());
    }
}
