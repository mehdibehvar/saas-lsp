<?php

namespace App\Modules\Shop\Http\Controllers\API;

use App\Core\Attribute\Http\Resources\Api\V1\AttributeResource;
use App\Core\Attribute\Utility\AttributeUtility;
use App\Core\General\DTOs\APIDTO;
use App\Core\General\Services\ResponseFactory\JsonResponse;
use App\Core\Term\Entities\Term;
use App\Core\Term\Http\Resources\API\V1\TermResource;
use App\Http\Controllers\Controller;
use App\Modules\Shop\Entities\Variant;
use App\Modules\Shop\Enums\ProductStatus;
use App\Modules\Shop\Http\Filters\ProductFilter;
use App\Modules\Shop\Http\Resources\Api\V1\ProductResource;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    public function list(Request $request)
    {
        $apiDTO = APIDTO::fromRequest($request);
        $productsFilter = (new ProductFilter());
        $productsFilter->byStatus(ProductStatus::OnSale->value)
            ->byAttributes($request)
            ->byPrices($request)
            ->bySort($request)
            ->with(['attributes', 'variants']);

        $products = $apiDTO->filterInstance($productsFilter);
        $productsCount = $products->get()->count();

        $products = $products->paginate($request->get('per_page') ?? config('pagination.default_per_page'), $apiDTO->getColumns());

        return JsonResponse::success('', ProductResource::collection($products)->additional([
            'products_count' => $productsCount,
        ]));
    }


    public function filter(Request $request)
    {
        $filterableAttributes = [];

        if ($request->filled('category_id')) {
            $categoryId = $request->get('category_id');
            $category = Term::findOrFail($categoryId);
            $filterableAttributes = AttributeResource::collection(AttributeUtility::getAllAttributesForCategory($category, $categoryId, false));
            $categories = Term::whereParentId($categoryId)->get();

            $variants = Variant::whereHas('product', function ($query) use ($categoryId){
                $query->where('category_id', $categoryId);
            })->where('inventory', '>=', 1);

        } else {
            $categories = Term::whereType('category')->whereModule('shop')->whereNull('parent_id')->get();
            $variants = Variant::where('inventory', '>=', 1);
        }

        $minPrice = $variants->min('price_percent');
        $maxPrice = $variants->max('price_percent');
        return JsonResponse::success('', [
            'attributes' => $filterableAttributes,
            'categories' => TermResource::collection($categories),
            'min_price'=> $minPrice === null ? 0 : $minPrice,
            'max_price'=> $maxPrice === null ? 0 :$maxPrice,
        ]);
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

        return JsonResponse::success('', ProductResource::make($product));
    }
}
