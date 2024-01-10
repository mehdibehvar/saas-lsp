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

namespace App\Modules\Shop\Http\Controllers\API;

use App\Core\Attribute\Utility\AttributeUtility;
use App\Core\General\DTOs\APIDTO;
use App\Core\General\Services\ResponseFactory\JsonResponse;
use App\Core\Term\Entities\Term;
use App\Http\Controllers\Controller;
use App\Modules\Shop\Entities\Variant;
use App\Modules\Shop\Enums\ProductStatus;
use App\Modules\Shop\Http\Filters\ProductFilter;
use App\Modules\Shop\Http\Resources\Api\V1\FilterResource;
use App\Modules\Shop\Http\Resources\Api\V1\ProductResource;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    public function list(Request $request)
    {
        $apiDTO         = APIDTO::fromRequest($request);
        $productsFilter = (new ProductFilter());
        $productsFilter->byStatus(ProductStatus::OnSale->value)
            ->byAttributes($request)
            ->byCategory($request)
            ->byPrices($request)
            ->bySort($request)
            ->with(['attributes', 'variants'])
        ;

        $products      = $apiDTO->filterInstance($productsFilter);
        $productsCount = $products->get()->count();

        $products = $products->paginate($request->get('per_page')
            ?? config('pagination.default_per_page'), $apiDTO->getColumns());

        return JsonResponse::success('', ProductResource::collection($products)->additional([
            'products_count' => $productsCount,
        ]));
    }

    public function filter(Request $request)
    {
        $filterableAttributes = [];
        $categories           = [];
        if ($request->filled('category_id')) {
            $categoryId           = (int) $request->get('category_id');
            $category             = Term::findOrFail($categoryId);
            $filterableAttributes = AttributeUtility::getAllAttributesForCategory($category, $categoryId, false);
            $categories           = Term::whereParentId($categoryId)->get();
            $categoryIds          = $categories->pluck('id')->toArray();
            $variants             = Variant::whereHas('product', static function ($query) use ($categoryIds): void {
                $query->whereIn('category_id', $categoryIds);
            })->where('inventory', '>=', 1);
        } else {
            $categories = Term::whereType('category')->whereModule('shop')->whereNull('parent_id')->get();
            $variants   = Variant::where('inventory', '>=', 1);
        }

        $minPrice = $variants->min('price_percent');
        $maxPrice = $variants->max('price_percent');

        return JsonResponse::success('', FilterResource::make([
            'attributes' => $filterableAttributes,
            'categories' => $categories,
            'min_price'  => $minPrice,
            'max_price'  => $maxPrice,
        ]));
    }

    public function find(Request $request, $productId)
    {
        $apiDTO = APIDTO::fromRequest($request);

        $productFilter = new ProductFilter();
        $product       = $productFilter
            ->with($apiDTO->getWith())
            ->cloneQuery()
            ->orWhere('slug', $productId)
            ->orWhere('id', $productId)
            ->first()
        ;

        if (null === $product) {
            return JsonResponse::notFound('');
        }

        return JsonResponse::success('', ProductResource::make($product));
    }
}
