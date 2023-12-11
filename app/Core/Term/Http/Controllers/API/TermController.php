<?php

namespace App\Core\Term\Http\Controllers\API;

use App\Core\General\DTOs\APIDTO;
use App\Core\General\Services\ResponseFactory\JsonResponse;
use App\Core\Term\Http\Filters\TermFilter;
use App\Core\Term\Utilities\TermUtility;
use App\Http\Controllers\Controller;
use App\Modules\CMS\Enums\PostStatus;
use App\Modules\Shop\Entities\Product;
use Illuminate\Http\Request;

class TermController extends Controller
{
    public function list(Request $request)
    {
        $apiDto = APIDTO::fromRequest($request);
        $termsFilter = (new TermFilter())
            ->byType($request->get('type'))
            ->byModule($request->get('module'));

        $terms = $apiDto->filterInstance($termsFilter);

        if ($request->has('order_by')) {
            $terms = $terms->orderBy('id', $request->get('order_by'));
        }

        $terms = $terms->get($apiDto->getColumns())->toArray();


        if ($request->filled('options') && $request->get('options') == 'flat_shop_products') {
            foreach ($terms as &$term){
                    $products = $term['on_sale_shop_products_with_limit'];
                    $flatten = TermUtility::flatDescendants($term, "on_sale_shop_products_with_limit","children_nodes");
                    $mergedItem = array_merge($products, $flatten);
                    $term['on_sale_shop_products_with_limit'] = array_filter($mergedItem);
                    unset($term['children_nodes']);
                }
        }

        return JsonResponse::success('',$terms);
    }

    public function find(Request $request, $id)
    {
        $apiDto = APIDTO::fromRequest($request);
        $termsFilter = new TermFilter();
        $term = $termsFilter
            ->with($apiDto->getWith())
            ->cloneQuery()
            ->orWhere('slug', $id)
            ->orWhere('id', $id)
            ->first();

        return JsonResponse::success('', $term->toArray());
    }


}
