<?php

namespace App\Modules\LMS\Product\Services;

use App\Modules\LMS\Product\Http\Filters\ProductsFilter;
use App\Modules\LMS\Product\Http\Resources\ProductsResource;
use Illuminate\Http\Request;

class ProductParamService
{
    private array $acceptedRequestData = [
        'with',
        's',
        'categories',
        'order-by',
        'dir',
        'per_page',
        'page',
    ];

    private array $acceptedParams = [
        'on_sale',
        'super_type',
        'terms',
        'product_type',
        'persona',
    ];

    public function __construct(private Request $request)
    {
    }

    public function result()
    {
        $products = (new ProductsFilter())
            ->with($request->get('with') ?? [])
            ->search($request->get('s'))
            ->onSale()
            ->queryParams($request->only($this->acceptedParams) ?? [])
            ->terms($request->get('categories'))
            ->filter(['persona' => $request->get('persona'), 'product_type' => $request->get('product_type')]);

        if ($request->has('order-by')) {
            $products = $products->orderBy($request->get('order-by'), $request->get('dir') ?? 'asc');
        }

        $products = $products->cloneQuery()
            ->paginate($request->get('per_page') ?? config('pagination.default_per_page'), ['*'], 'page', $request->get('page'));

        ProductsResource::collection($products);
    }

    private function sanitizeData()
    {

    }
}
