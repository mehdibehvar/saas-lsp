<?php

namespace App\Modules\Shop\Http\Controllers\API;

use App\Core\General\DTOs\APIDTO;
use App\Core\General\Services\ResponseFactory\JsonResponse;
use App\Http\Controllers\Controller;
use App\Modules\Shop\Enums\ProductStatus;
use App\Modules\Shop\Http\Filters\ProductFilter;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    public function list(Request $request)
    {
        $apiDTO = APIDTO::fromRequest($request);
        $productsFilter = (new ProductFilter());
        $productsFilter->byStatus(ProductStatus::OnSale->value);
        $products = $apiDTO->filterInstance($productsFilter);

        if ($request->has('order_by')) {
            $products = $products->orderBy('id', $request->get('order_by'));
        } else {
            $products = $products->orderByDesc('id');
        }

        $products = $products->paginate($request->get('per_page') ?? config('pagination.default_per_page'), $apiDTO->getColumns());

        //ProductResource::collection($products);

        return JsonResponse::success('', ($products?->toArray() ?? []));
    }

    public function find(Request $request, $id)
    {
        $apiDTO = APIDTO::fromRequest($request);

        $productFilter = new ProductFilter();
        $product = $productFilter
            ->with($apiDTO->getWith())
            ->cloneQuery()
            ->orWhere('slug', $id)
            ->orWhere('id', $id)
            ->first();

        if (is_null($product)) {
            return JsonResponse::notFound('');
        }

       // ProductResource::make($product);

        return JsonResponse::success('', ($product?->toArray() ?? []));
    }
}
